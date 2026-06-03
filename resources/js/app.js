// resources/js/app.js
import Alpine from 'alpinejs';

// =========================================================================
// 0. ALPINE STORES (Nguồn dữ liệu duy nhất)
// =========================================================================
import { registerStores } from './stores/index.js';
registerStores(Alpine);

// =========================================================================
// 1. MODULE CỐT LÕI / DÙNG CHUNG
// =========================================================================
import './core/helpers.js';
import './core/speech.js';
import './core/auth.js';      // Auth module (setup fetch interceptor + window.logout)
import api from './core/api-client.js';

// CSS styles
import '../css/exercise.css';
import '../css/chinese.css';

// API client tập trung - dùng trong tất cả Alpine components
window.$api = api;

// =========================================================================
// 2. MODULE TIẾNG ANH
// =========================================================================

import './english/vocab-state.js';
import './english/vocab-helpers.js';
import './english/vocab-state-manager.js';

import './english/vocab-speech.js';
import './english/vocab-crud.js';
import './english/vocab-dictionary.js';
import './english/vocab-ai.js';

// Writing modules
import './english/writing/writing-state.js';
import './english/writing/writing-core.js';
import './english/writing/writing-run.js';
import './english/writing/writing-result.js';
import './english/writing/writing-options.js';
import './english/writing/writing-history.js';
import './english/vocab-writing.js';

// Listening submodules
import './english/listening/listening-core.js';
import './english/listening/listening-tabs.js';
import './english/listening/listening-editor.js';
import './english/listening/listening-api.js';
import './english/listening/listening-dialogs.js';
import './english/vocab-listening.js';

// Exercise submodules
import './english/exercise/exercise-ui.js';
import './english/exercise/exercise-core.js';
import './english/exercise/exercise-mcq.js';
import './english/exercise/exercise-fill.js';
import './english/exercise/exercise-navigation.js';
import './english/exercise/exercise-history.js';
import './english/exercise/exercise-pending.js';

import './english/vocab-exercise.js';

// Main English Manager Component
import './vocab-manager.js';

// =========================================================================
// 3. MODULE TIẾNG TRUNG
// =========================================================================
import './chinese/chinese-state.js';
import './chinese/chinese-helpers.js';
import './chinese/chinese-speech.js';
import './chinese/chinese-crud.js';
import './chinese/chinese-ai.js';
import './chinese/chinese-state-manager.js';

// Exercise submodules
import './chinese/exercise/chinese-exercise-ui.js';
import './chinese/exercise/chinese-exercise-core.js';
import './chinese/exercise/chinese-exercise-mcq.js';
import './chinese/exercise/chinese-exercise-fill.js';
import './chinese/exercise/chinese-exercise-navigation.js';
import './chinese/exercise/chinese-exercise-history.js';
import './chinese/exercise/chinese-exercise-pending.js';
import './chinese/chinese-exercise.js';

// Listening submodules
import './chinese/listening/chinese-listening-core.js';
import './chinese/listening/chinese-listening-tabs.js';
import './chinese/listening/chinese-listening-editor.js';
import './chinese/listening/chinese-listening-api.js';
import './chinese/listening/chinese-listening-dialogs.js';
import './chinese/chinese-listening.js';

// Main Chinese Manager Component
import './chinese-manager.js';

// Đồng bộ Alpine Store → window objects (tương thích ngược)
Alpine.store('english', {
    ...Alpine.store('english'),
    get vocabState() { return this; },
});

window.Alpine = Alpine;
Alpine.start();