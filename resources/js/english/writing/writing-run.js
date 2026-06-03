/**
 * writing-run.js
 * Chỉ giữ method đặc thù: writingGetBlankWidth
 */
window.writingRun = {
    writingGetBlankWidth(wordIndex) {
        const value = this.writingGetBlankValue(wordIndex) || '';
        const length = value.length;
        const minWidth = 12;
        const maxWidth = 36;
        const width = Math.min(Math.max(minWidth, length + 2), maxWidth);
        return width + 'ch';
    },
};