/**
 * chinese/chinese-state-manager.js
 * Quản lý hash URL cho Chinese.
 * Sử dụng baseStateManager để tránh duplicate code.
 */
import baseStateManager from '../core/base-state-manager.js';

window.chineseStateManager = {
    ...baseStateManager,

    validSteps: ['options', 'exercise-finished', 'listening'],

    /** Chinese chỉ nhận exercise có session_type Chinese */
    languageCheck(snapshot) {
        const chineseTypes = ['hanzi_meaning', 'meaning_hanzi', 'pinyin_hanzi', 'hanzi_pinyin', 'tone', 'radical'];
        if ((snapshot.language && snapshot.language !== 'chinese') &&
            !chineseTypes.includes(snapshot.sessionType)) {
            return false;
        }
        return true;
    },
};