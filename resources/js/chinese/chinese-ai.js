/**
 * chinese/chinese-ai.js
 * AI Extract module for Chinese.
 * Uses baseAiModule internally with Chinese-specific config.
 */
import baseAiModule from '../core/base-ai-module.js';

window.chineseAi = {
    ...baseAiModule,
    apiPrefix: '/api/chinese/vocabularies',
    mapItemForSave(item) {
        return {
            word: item.word,
            pinyin: item.pinyin || '',
            type: item.type || 'noun',
            meaning: item.meaning,
            tone: item.tone ?? null,
            radical_id: item.radical_id ?? null,
        };
    },
};