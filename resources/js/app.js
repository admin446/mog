import './bootstrap';

// 引入 Tabler 核心 JS
import '@tabler/core/dist/js/tabler.min.js';

// 引入並全域化 SweetAlert2 (為了方便在 Blade 或其他 JS 中呼叫)
import Swal from 'sweetalert2';
window.Swal = Swal;

// FilePond
import * as FilePond from 'filepond';
import FilePondPluginImagePreview from 'filepond-plugin-image-preview';
import FilePondPluginFileValidateType from 'filepond-plugin-file-validate-type';

import 'filepond/dist/filepond.min.css';
import 'filepond-plugin-image-preview/dist/filepond-plugin-image-preview.css';
// 註冊 FilePond 外掛
FilePond.registerPlugin(FilePondPluginImagePreview, FilePondPluginFileValidateType);
window.FilePond = FilePond;

// 將 Alpine 綁定到 window 物件上，這樣如果需要在瀏覽器 Console 進行除錯會很方便
import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();
