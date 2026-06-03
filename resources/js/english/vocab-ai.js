/**
 * english/vocab-ai.js
 * AI Extract module for English.
 * Uses baseAiModule internally to avoid code duplication.
 */
import baseAiModule from '../core/base-ai-module.js';

window.vocabAi = {
    ...baseAiModule,
    apiPrefix: '/api/vocabularies',
    mapItemForSave(item) {
        return { word: item.word, type: item.type, meaning: item.meaning };
    },
};