@extends('layouts.app')

@section('title', '讀卡機感應綁定 - Music Of Game')

@section('content')
    <div class="row justify-content-center" x-data="advancedReader()">
        <div class="col-md-8">
            <div class="card border-primary shadow-sm">
                <div class="card-status-top bg-primary"></div>
                <div class="card-body text-center py-5">
                    <div class="mb-4">
                        <span class="avatar avatar-xl bg-primary-lt" :class="isConnected ? 'animate-pulse' : ''">
                            <i class="ti ti-usb" style="font-size: 2.5rem;"></i>
                        </span>
                    </div>
                    <h2 x-text="statusTitle">等待連接讀卡機</h2>
                    <p class="text-secondary mb-4" x-text="statusDesc">請點擊下方按鈕連接您的 PN532 設備</p>

                    <div x-show="!isConnected">
                        <button type="button" @click="initHardware" class="btn btn-primary btn-lg px-5">
                            <i class="ti ti-plug me-2"></i> 連接設備
                        </button>
                    </div>

                    <div x-show="isConnected" style="display: none;" x-transition>
                        <div class="row justify-content-center">
                            <div class="col-md-8">
                                <div class="input-group mb-3">
                                    <span class="input-group-text">卡片備註</span>
                                    <input type="text" x-model="cardName" class="form-control" placeholder="感應後自動套用的名稱">
                                </div>
                                <div class="progress progress-sm mb-3" x-show="isProcessing">
                                    <div class="progress-bar progress-bar-indeterminate"></div>
                                </div>

                                {{-- UI Debug 訊息區塊 --}}
                                <div class="bg-dark p-3 rounded font-monospace text-start overflow-auto"
                                    style="height: 150px;">
                                    <template x-for="log in logs" :key="log.id">
                                        <div class="small mb-1" :style="{ color: log.color }">
                                            <span class="text-muted me-2" x-text="log.time"></span>
                                            <span x-text="log.msg"></span>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('user.cards.index') }}" class="btn btn-link">返回列表</a>
                    <span class="badge bg-green-lt" x-show="isConnected" style="display: none;">Device Online</span>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('advancedReader', () => {
                let port = null;
                let reader = null;
                let keepReading = false;

                // PN532 指令封裝：自動計算 LCS 與 DCS 校驗碼
                const wrapPn532 = (data) => {
                    const len = data.length + 1;
                    const lcs = (256 - (len % 256)) % 256;
                    let sum = 0xD4;
                    data.forEach(b => sum += b);
                    const dcs = (256 - (sum % 256)) % 256;
                    return new Uint8Array([0x00, 0x00, 0xFF, len, lcs, 0xD4, ...data, dcs, 0x00]);
                };

                const RESET_CMD = new Uint8Array([0x00, 0x00, 0xFF, 0x00, 0xFF, 0x00]);
                const SAM_CONFIG = wrapPn532([0x14, 0x01, 0x17]);

                // 🌟 關鍵修復 1：將尋卡次數改為 0x05 (約 1.5 秒)。
                // 這迫使讀卡機每 1.5 秒就必須回報一次狀態，徹底防止 Windows/Mac 將 USB 強制休眠！
                const CMD_AUTO_POLL = wrapPn532([0x60, 0x05, 0x01, 0x00, 0x01, 0x02]);

                const toHex = (arr) => Array.from(arr).map(b => b.toString(16).padStart(2, '0').toUpperCase()).join(' ');

                return {
                    isConnected: false,
                    isProcessing: false,
                    statusTitle: '等待連接讀卡機',
                    statusDesc: '請點擊按鈕連接 PN532',
                    cardName: '',
                    logs: [],

                    addLog(msg, type = 'info') {
                        const colorMap = { 'info': '#a78bfa', 'success': '#4ade80', 'error': '#f87171', 'rx': '#fbbf24' };
                        this.logs.unshift({ id: Math.random(), time: new Date().toLocaleTimeString(), msg, color: colorMap[type] });
                        if (this.logs.length > 30) this.logs.pop();
                    },

                    async initHardware() {
                        try {
                            port = await navigator.serial.requestPort();
                            await port.open({ baudRate: 115200 });
                            this.isConnected = true;
                            keepReading = true;
                            this.isProcessing = false;
                            this.readLoop();

                            const writer = port.writable.getWriter();
                            this.addLog('正在啟動設備...', 'info');
                            await writer.write(RESET_CMD);
                            await new Promise(r => setTimeout(r, 100));
                            await writer.write(SAM_CONFIG);
                            await new Promise(r => setTimeout(r, 200));

                            this.addLog('📡 自動感應已就緒，請放卡', 'success');
                            await writer.write(CMD_AUTO_POLL);
                            writer.releaseLock();
                        } catch (e) {
                            this.addLog('連線失敗: ' + e.message, 'error');
                        }
                    },

                    async readLoop() {
                        reader = port.readable.getReader();
                        let buffer = [];
                        try {
                            while (keepReading) {
                                const { value, done } = await reader.read();
                                if (done) break;
                                value.forEach(b => buffer.push(b));

                                while (buffer.length >= 6) {
                                    let start = buffer.findIndex((b, i, a) => b === 0x00 && a[i+1] === 0x00 && a[i+2] === 0xFF);
                                    if (start === -1) { if (buffer.length > 50) buffer = []; break; }
                                    if (start > 0) buffer = buffer.slice(start);

                                    if (buffer[3] === 0x00 && buffer[4] === 0xFF && buffer[5] === 0x00) {
                                        buffer = buffer.slice(6);
                                        continue;
                                    }
                                    let len = buffer[3];
                                    if (buffer.length >= len + 7) {
                                        let frame = buffer.slice(0, len + 7);
                                        buffer = buffer.slice(len + 7);
                                        this.processFrame(frame);
                                    } else { break; }
                                }
                            }
                        } catch (err) {
                            console.error('讀取迴圈中斷:', err);
                        } finally {
                            if (reader) reader.releaseLock();
                        }
                    },

                    processFrame(frame) {
                        if (frame[5] !== 0xD5) return;

                        // 1. 處理感應到的卡片 (AutoPoll 回應)
                        if (frame[6] === 0x61) {
                            if (frame[7] === 0) {
                                // 🌟 關鍵修復 2：收到「沒卡片」後，給予 100 毫秒的硬體冷卻時間，
                                // 再發送下一次指令，避免 UART 序列埠因為 0 毫秒的連續讀寫而卡死。
                                setTimeout(() => this.restartAutoPoll(), 100);
                                return;
                            }

                            const tg = frame[8] & 0x0F;

                            // 搜尋 FeliCa Amusement IC 特徵 (01 2E)
                            let aicIndex = Array.from(frame).findIndex((b, i, a) => b === 0x01 && a[i+1] === 0x2E);

                            if (aicIndex !== -1) {
                                let idm = Array.from(frame.slice(aicIndex, aicIndex + 8));
                                let idmHex = idm.map(b => b.toString(16).padStart(2, '0')).join('').toUpperCase();
                                this.addLog(`✅ 找到 AIC 卡: ${idmHex}`, 'success');
                                this.tempType = 'felica';
                                this.readAicSector(tg, idm, idmHex);
                            } else {
                                // 判斷是否為 Mifare (Aime)
                                let type = frame[8] >> 4;
                                if (type === 0) {
                                    let uidLen = frame[11];
                                    let uidHex = Array.from(frame.slice(12, 12 + uidLen)).map(b => b.toString(16).padStart(2, '0')).join('').toUpperCase();
                                    this.addLog(`✅ 找到 Aime 卡: ${uidHex}`, 'success');
                                    this.submitBinding(uidHex, '0'.repeat(32), 'mifare');
                                } else {
                                    this.addLog('⚠️ 不支援的卡片格式，請換卡', 'info');
                                    setTimeout(() => this.restartAutoPoll(), 1500);
                                }
                            }
                        }

                        // 2. 處理讀取加密區塊回應 (InDataExchange)
                        if (frame[6] === 0x41) {
                            // frame[7] 是狀態碼，0x00 代表通訊成功
                            if (frame[7] === 0x00) {
                                let rawBlock = Array.from(frame.slice(frame.length - 18, frame.length - 2)).map(b => b.toString(16).padStart(2, '0')).join('').toUpperCase();
                                this.addLog('🔓 數據讀取成功，提交伺服器', 'success');
                                this.submitBinding(this.tempUid, rawBlock, this.tempType);
                            } else {
                                this.addLog(`❌ 讀取失敗，請重新放置卡片`, 'error');
                                setTimeout(() => this.restartAutoPoll(), 1500);
                            }
                        }
                    },

                    async readAicSector(tg, idm, hex) {
                        this.tempUid = hex;
                        const payload = [0x40, tg, 0x10, 0x06, ...idm, 0x01, 0x0B, 0x00, 0x01, 0x80, 0x00];
                        const writer = port.writable.getWriter();
                        await writer.write(wrapPn532(payload));
                        writer.releaseLock();
                    },

                    async restartAutoPoll() {
                        if (this.isProcessing || !this.isConnected || !keepReading) return;
                        try {
                            const writer = port.writable.getWriter();
                            await writer.write(CMD_AUTO_POLL);
                            writer.releaseLock();
                        } catch (e) {
                            console.error('重啟感應失敗', e);
                        }
                    },

                    async submitBinding(uid, rawBlock, cardType) {
                        if (this.isProcessing) return;
                        this.isProcessing = true;

                        try {
                            const res = await fetch('{{ route('user.cards.store_advanced') }}', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                body: JSON.stringify({ uid, card_type: cardType, raw_block: rawBlock, name: this.cardName })
                            });
                            const data = await res.json();

                            if (res.ok) {
                                await window.Swal.fire({ icon: 'success', title: '完成！', text: '卡片已成功綁定', timer: 1500, showConfirmButton: false });
                                window.location.href = '{{ route('user.cards.index') }}';
                            } else {
                                throw new Error(data.message);
                            }
                        } catch (e) {
                            window.Swal.fire('綁定失敗', e.message, 'error');
                            this.addLog(`❌ 失敗: ${e.message}`, 'error');

                            // 失敗後解鎖，並延遲 2 秒後自動重啟尋卡
                            this.isProcessing = false;
                            setTimeout(() => this.restartAutoPoll(), 2000);
                        }
                    }
                };
            });
        });
    </script>
@endsection
