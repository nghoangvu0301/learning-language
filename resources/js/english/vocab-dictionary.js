// modules/vocab-dictionary.js
// ─────────────────────────────────────────────
// TRA TỪ ĐIỂN CHUYÊN SÂU
// ─────────────────────────────────────────────
window.vocabDictionary = {
    /**
     * Mở modal tra từ điển chuyên sâu
     * Kết hợp Free Dictionary API + Cambridge Dictionary API
     */
    async openDictionaryModal(word) {
        if (!word) return;
        
        this.showDictionaryModal = true;
        this.dictionaryLoading = true;
        this.dictionaryError = null;
        this.dictionaryData = null;
        
        try {
            const response = await fetch(`/api/dictionary/lookup/${encodeURIComponent(word)}`);
            
            if (!response.ok) {
                throw new Error('Không thể tải dữ liệu từ điển');
            }
            
            const data = await response.json();
            
            if (!data.freeDict && !data.cambridge) {
                throw new Error('Không tìm thấy thông tin cho từ "' + word + '"');
            }
            
            if (data.freeDict && data.freeDict[0]) {
                this.dictionaryData = {
                    word: data.freeDict[0].word || word,
                    phonetic: data.freeDict[0].phonetic || data.freeDict[0].phonetics?.[0]?.text || 'Chưa có phiên âm',
                    meanings: data.freeDict[0].meanings || []
                };
            } else {
                this.dictionaryData = {
                    word: word,
                    phonetic: 'Chưa có phiên âm',
                    meanings: []
                };
            }
            
        } catch (error) {
            console.error('Lỗi tra từ:', error);
            this.dictionaryError = error.message;
        } finally {
            this.dictionaryLoading = false;
        }
    },

    /**
     * Đóng modal tra từ điển
     */
    closeDictionaryModal() {
        this.showDictionaryModal = false;
        this.dictionaryData = null;
        this.dictionaryError = null;
    },
};