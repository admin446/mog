@extends('layouts.app')

@section('title', '新增版型 - MOG')

@section('page-header')
    <div class="row g-2 align-items-center">
        <div class="col">
            <div class="mb-1">
                <ol class="breadcrumb" aria-label="breadcrumbs">
                    <li class="breadcrumb-item"><a href="{{ route('admin.signage.layouts.index') }}">畫布版型管理</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><a href="#">新增版型</a></li>
                </ol>
            </div>
            <h2 class="page-title">新增畫布版型</h2>
        </div>
        <div class="col-auto ms-auto d-print-none">
            <a href="{{ route('admin.signage.layouts.index') }}" class="btn btn-link text-secondary">
                <i class="ti ti-arrow-left me-2"></i> 返回列表
            </a>
        </div>
    </div>
@endsection

@section('content')
    <div class="row row-cards justify-content-center" x-data="layoutEditor()">
        <div class="col-lg-12">
            <form class="card" action="{{ route('admin.signage.layouts.store') }}" method="POST">
                @csrf

                <div class="card-header">
                    <h3 class="card-title">定義版型結構與區塊</h3>
                </div>

                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-7">
                            <div class="d-flex justify-content-between align-items-end mb-2">
                                <label class="form-label mb-0">視覺化佈局 (Drag & Resize)</label>
                                <div class="btn-list">
                                    <button type="button" class="btn btn-sm btn-outline-primary"
                                        @click="addBlock('media')">
                                        <i class="ti ti-photo me-1"></i> 媒體
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-success"
                                        @click="addBlock('marquee')">
                                        <i class="ti ti-letter-case me-1"></i> 跑馬燈
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-info" @click="addBlock('clock')">
                                        <i class="ti ti-clock me-1"></i> 時鐘
                                    </button>
                                </div>
                            </div>

                            <div class="bg-dark position-relative overflow-hidden rounded"
                                style="aspect-ratio: 16/9; border: 2px dashed #6e7582; touch-action: none;" x-ref="canvas"
                                @mousemove.window="onMouseMove($event)" @mouseup.window="onMouseUp($event)">

                                <template x-for="(block, index) in schema" :key="block.id">
                                    <div class="position-absolute d-flex align-items-center justify-content-center text-white shadow-sm"
                                        style="border: 2px solid rgba(255,255,255,0.9); cursor: grab; transition: background-color 0.2s;"
                                        :style="`
                                                                                                                                                                                                         left: ${block.x}%;
                                                                                                                                                                                                         top: ${block.y}%;
                                                                                                                                                                                                         width: ${block.w}%;
                                                                                                                                                                                                         height: ${block.h}%;
                                                                                                                                                                                                         z-index: ${block.z_index};
                                                                                                                                                                                                         background-color: ${getBlockColor(block.type)};
                                                                                                                                                                                                     `"
                                        @mousedown.prevent="startDrag(index, $event)">

                                        <div class="text-center user-select-none">
                                            <div class="font-weight-bold">
                                                <i class="ti me-1"
                                                    :class="{
                                                        'ti-photo': block.type === 'media',
                                                        'ti-letter-case': block.type === 'marquee',
                                                        'ti-clock': block.type === 'clock',
                                                        'ti-code': block.type === 'html'
                                                    }"></i>
                                                <span x-text="block.type.toUpperCase()"></span>
                                            </div>
                                            <div class="small opacity-75 mt-1" x-text="`${block.w}% x ${block.h}%`"></div>
                                        </div>

                                        <button type="button"
                                            class="btn-close btn-close-white position-absolute top-0 end-0 m-1"
                                            style="width: 0.5rem; height: 0.5rem;"
                                            @click.stop="removeBlock(index)"></button>

                                        <div class="position-absolute bottom-0 end-0 bg-white border border-dark"
                                            style="width: 12px; height: 12px; cursor: se-resize;"
                                            @mousedown.prevent.stop="startResize(index, $event)">
                                        </div>
                                    </div>
                                </template>

                                <div x-show="schema.length === 0"
                                    class="position-absolute top-50 start-50 translate-middle text-muted text-center user-select-none">
                                    <i class="ti ti-layout-board-split fs-1"></i>
                                    <p class="mt-2">請點擊上方按鈕新增區塊</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-5">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label required">版型名稱</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                        name="name" value="{{ old('name') }}" placeholder="例如：橫式(含側邊攔)" required
                                        autofocus>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label required">解析度基準 (決定像素換算比例)</label>
                                    <select class="form-select @error('resolution') is-invalid @enderror" name="resolution"
                                        required x-model="resolutionName" @change="updateResolution()">
                                        <option value="1920x1080">1920x1080 (橫式 FHD)</option>
                                        <option value="1080x1920">1080x1920 (直式 FHD)</option>
                                        <option value="3840x2160">3840x2160 (橫式 4K)</option>
                                        <option value="2160x3840">2160x3840 (直式 4K)</option>
                                    </select>
                                    @error('resolution')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 border-top pt-3 mt-4">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div>
                                            <label class="form-label required mb-0 d-inline-block me-3">區塊參數清單</label>
                                            <span class="badge bg-blue-lt" x-text="`共 ${schema.length} 個區塊`"></span>
                                        </div>

                                        <label class="form-check form-switch mb-0">
                                            <input class="form-check-input" type="checkbox" x-model="isPixelMode">
                                            <span class="form-check-label font-weight-medium"
                                                x-text="isPixelMode ? '目前輸入模式：像素 (px)' : '目前輸入模式：百分比 (%)'"></span>
                                        </label>
                                    </div>

                                    <div class="text-secondary small mb-2">
                                        <i class="ti ti-info-circle"></i> 系統底層將一律以百分比儲存以適應各尺寸螢幕。您可切換為像素模式進行直覺輸入。
                                    </div>

                                    <div class="table-responsive border rounded bg-white">
                                        <table class="table table-vcenter table-sm mb-0">
                                            <thead class="table-light text-center">
                                                <tr>
                                                    <th class="w-1"></th>
                                                    <th style="width: 20%">類型</th>
                                                    <th x-text="isPixelMode ? 'X (px)' : 'X (%)'"></th>
                                                    <th x-text="isPixelMode ? 'Y (px)' : 'Y (%)'"></th>
                                                    <th x-text="isPixelMode ? '寬 (px)' : '寬 (%)'"></th>
                                                    <th x-text="isPixelMode ? '高 (px)' : '高 (%)'"></th>
                                                    <th>Z層</th>
                                                    <th class="w-1"></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <template x-for="(block, index) in schema" :key="block.id">
                                                    <tr :class="{ 'bg-light': activeBlockIndex === index }"
                                                        @click="activeBlockIndex = index">

                                                        <td class="align-middle text-center">
                                                            <div class="rounded shadow-sm d-inline-block"
                                                                style="width: 16px; height: 16px; border: 1px solid rgba(0,0,0,0.1);"
                                                                :style="`background-color: ${getBlockColor(block.type)};`">
                                                            </div>
                                                        </td>

                                                        <td>
                                                            <select class="form-select form-select-sm"
                                                                x-model="block.type">
                                                                <option value="media">媒體</option>
                                                                <option value="marquee">跑馬燈</option>
                                                                <option value="clock">時鐘</option>
                                                                <option value="html">自訂代碼</option>
                                                            </select>
                                                        </td>

                                                        <td>
                                                            <input type="number"
                                                                class="form-control form-control-sm text-center px-1"
                                                                :step="isPixelMode ? '1' : '0.1'"
                                                                :value="isPixelMode ? getPx(block.x, 'w') : block.x"
                                                                @input="updateBlockValue(index, 'x', $event.target.value, 'w')">
                                                        </td>
                                                        <td>
                                                            <input type="number"
                                                                class="form-control form-control-sm text-center px-1"
                                                                :step="isPixelMode ? '1' : '0.1'"
                                                                :value="isPixelMode ? getPx(block.y, 'h') : block.y"
                                                                @input="updateBlockValue(index, 'y', $event.target.value, 'h')">
                                                        </td>
                                                        <td>
                                                            <input type="number" min="0"
                                                                class="form-control form-control-sm text-center px-1"
                                                                :step="isPixelMode ? '1' : '0.1'"
                                                                :value="isPixelMode ? getPx(block.w, 'w') : block.w"
                                                                @input="updateBlockValue(index, 'w', $event.target.value, 'w')">
                                                        </td>
                                                        <td>
                                                            <input type="number" min="0"
                                                                class="form-control form-control-sm text-center px-1"
                                                                :step="isPixelMode ? '1' : '0.1'"
                                                                :value="isPixelMode ? getPx(block.h, 'h') : block.h"
                                                                @input="updateBlockValue(index, 'h', $event.target.value, 'h')">
                                                        </td>

                                                        <td><input type="number" step="1"
                                                                class="form-control form-control-sm text-center px-1"
                                                                x-model.number="block.z_index"></td>
                                                        <td>
                                                            <button type="button"
                                                                class="btn btn-sm btn-icon text-danger btn-ghost-danger"
                                                                @click.stop="removeBlock(index)" title="移除此區塊">
                                                                <i class="ti ti-trash"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                </template>
                                                <tr x-show="schema.length === 0">
                                                    <td colspan="8" class="text-center text-muted py-3">
                                                        目前尚未建立區塊，請點擊上方按鈕新增。</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <input type="hidden" name="schema" :value="jsonString">
                                    @error('schema')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer text-end">
                    <div class="d-flex">
                        <a href="{{ route('admin.signage.layouts.index') }}" class="btn btn-link">取消</a>
                        <button type="submit" class="btn btn-primary ms-auto" :disabled="schema.length === 0">
                            <i class="ti ti-device-floppy me-2"></i> 儲存配置
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function layoutEditor() {
            return {
                // 初始化狀態 (預設給一個滿版的媒體區塊)
                schema: [{
                    id: 'block_' + Date.now(),
                    type: 'media',
                    x: 0,
                    y: 0,
                    w: 100,
                    h: 100,
                    z_index: 1
                }],

                activeBlockIndex: null,
                actionType: null,
                startX: 0,
                startY: 0,
                startBlockX: 0,
                startBlockY: 0,
                startBlockW: 0,
                startBlockH: 0,
                isPixelMode: false, // 是否開啟像素輸入模式
                resolutionName: '1920x1080', // 預設解析度
                baseWidth: 1920, // 基準寬
                baseHeight: 1080, // 基準高

                init() {
                    this.updateResolution(); // 初始化時設定基準寬高
                    // 監聽鍵盤事件以支援快捷刪除
                    window.addEventListener('keydown', (e) => {
                        if ((e.key === 'Delete' || e.key === 'Backspace') && this.activeBlockIndex !== null) {
                            if (e.target.tagName !== 'INPUT' && e.target.tagName !== 'SELECT' && e.target
                                .tagName !== 'TEXTAREA') {
                                this.removeBlock(this.activeBlockIndex);
                            }
                        }
                    });
                },

                // 解析選擇的螢幕解析度 (例如將 '1920x1080' 拆成寬與高)
                updateResolution() {
                    const parts = this.resolutionName.split('x');
                    this.baseWidth = parseInt(parts[0]) || 1920;
                    this.baseHeight = parseInt(parts[1]) || 1080;
                },

                // 將 百分比 轉換為 像素 (用於表格顯示)
                getPx(percent, axis) {
                    const base = (axis === 'w') ? this.baseWidth : this.baseHeight;
                    // 四捨五入成整數像素
                    return Math.round((percent / 100) * base);
                },

                // 處理表格輸入的數值寫入 Schema (包含 px 轉回 %)
                updateBlockValue(index, field, value, axis) {
                    let numValue = parseFloat(value) || 0;

                    if (this.isPixelMode) {
                        // 如果是像素模式，將輸入的 px 轉換為 % 存入陣列
                        const base = (axis === 'w') ? this.baseWidth : this.baseHeight;
                        let percent = (numValue / base) * 100;
                        // 保留小數點後一位
                        this.schema[index][field] = Math.round(percent * 10) / 10;
                    } else {
                        // 如果是百分比模式，直接存入
                        this.schema[index][field] = numValue;
                    }
                },

                // Getter: 自動轉成 JSON 給 hidden input
                get jsonString() {
                    return JSON.stringify(this.schema, null, 4);
                },

                // 取得區塊顏色 (供畫布與表格同步使用)
                getBlockColor(type) {
                    const colors = {
                        'media': 'rgba(32, 107, 196, 0.8)', // 藍
                        'marquee': 'rgba(47, 179, 68, 0.8)', // 綠
                        'clock': 'rgba(45, 168, 216, 0.8)', // 淺藍
                        'html': 'rgba(245, 159, 0, 0.8)', // 橘黃
                        'default': 'rgba(108, 122, 139, 0.8)' // 灰
                    };
                    return colors[type] || colors['default'];
                },

                addBlock(type) {
                    this.schema.push({
                        id: 'block_' + Date.now() + Math.floor(Math.random() * 1000),
                        type: type,
                        x: 35,
                        y: 35,
                        w: 30,
                        h: 30,
                        z_index: this.schema.length + 1
                    });
                },

                removeBlock(index) {
                    this.schema.splice(index, 1);
                    this.activeBlockIndex = null;
                },

                startDrag(index, event) {
                    this.activeBlockIndex = index;
                    this.actionType = 'drag';
                    this.startX = event.clientX;
                    this.startY = event.clientY;
                    this.startBlockX = this.schema[index].x;
                    this.startBlockY = this.schema[index].y;

                    // 點擊時移至最上層
                    this.schema.forEach((b, i) => {
                        b.z_index = (i === index) ? 99 : 1;
                    });

                    document.body.style.cursor = 'grabbing';
                },

                startResize(index, event) {
                    this.activeBlockIndex = index;
                    this.actionType = 'resize';
                    this.startX = event.clientX;
                    this.startY = event.clientY;
                    this.startBlockW = this.schema[index].w;
                    this.startBlockH = this.schema[index].h;

                    this.schema.forEach((b, i) => {
                        b.z_index = (i === index) ? 99 : 1;
                    });

                    document.body.style.cursor = 'se-resize';
                },

                onMouseMove(event) {
                    if (this.activeBlockIndex === null) return;

                    const canvasEl = this.$refs.canvas;
                    if (!canvasEl) return;

                    const canvasRect = canvasEl.getBoundingClientRect();
                    const deltaXPercent = ((event.clientX - this.startX) / canvasRect.width) * 100;
                    const deltaYPercent = ((event.clientY - this.startY) / canvasRect.height) * 100;

                    const block = this.schema[this.activeBlockIndex];

                    if (this.actionType === 'drag') {
                        let newX = this.startBlockX + deltaXPercent;
                        let newY = this.startBlockY + deltaYPercent;
                        block.x = Math.max(0, Math.min(100 - block.w, newX));
                        block.y = Math.max(0, Math.min(100 - block.h, newY));
                    } else if (this.actionType === 'resize') {
                        let newW = this.startBlockW + deltaXPercent;
                        let newH = this.startBlockH + deltaYPercent;
                        block.w = Math.max(5, Math.min(100 - block.x, newW));
                        block.h = Math.max(5, Math.min(100 - block.y, newH));
                    }

                    // 四捨五入到小數第一位
                    block.x = Math.round(block.x * 10) / 10;
                    block.y = Math.round(block.y * 10) / 10;
                    block.w = Math.round(block.w * 10) / 10;
                    block.h = Math.round(block.h * 10) / 10;
                },

                onMouseUp() {
                    if (this.activeBlockIndex !== null) {
                        this.actionType = null;
                        document.body.style.cursor = 'default';
                    }
                }
            };
        }
    </script>
@endsection
