/**
 * stores/index.js - Đăng ký Alpine Stores
 * Tất cả stores được đăng ký tại đây
 */
import englishStore from './english-store.js';

export function registerStores(Alpine) {
    englishStore(Alpine);
}