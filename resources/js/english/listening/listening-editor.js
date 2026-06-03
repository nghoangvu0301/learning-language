// modules/listening/listening-editor.js
window.vocabListeningEditor = {
    // ─────────────────────────────────────────────
    // PHÁT ÂM (đọc theo câu, dừng giữa câu)
    // ─────────────────────────────────────────────

    /**
     * Chia đoạn văn thành các câu
     */
    splitIntoSentences(text) {
        // Tách câu dựa trên dấu . ! ? theo sau là khoảng trắng hoặc xuống dòng
        const sentences = text.match(/[^.!?]+[.!?]+(\s|$)/g) || [text];
        return sentences.map(s => s.trim()).filter(s => s.length > 0);
    },

    /**
     * Đọc câu tiếp theo
     */
/**
 * Load danh sách giọng đọc có sẵn
 */
        loadAvailableVoices() {
            if (!window.speechSynthesis) return;
            
            const voices = window.speechSynthesis.getVoices();
            // Lọc giọng tiếng Anh
            this.speechAvailableVoices = voices.filter(voice => 
                voice.lang.startsWith('en-')
            );
            
            // Nếu chưa có giọng mặc định, chọn giọng Anh-Mỹ đầu tiên
            if (!this.speechVoice && this.speechAvailableVoices.length > 0) {
                this.speechVoice = this.speechAvailableVoices.find(v => v.lang === 'en-US') 
                    || this.speechAvailableVoices[0];
            }
            
            // Debug: in ra console để kiểm tra
            console.log('Available voices:', this.speechAvailableVoices.map(v => v.name));
        },

    /**
     * Thay đổi tốc độ đọc
     */
    changeSpeechRate(rate) {
        this.speechRate = parseFloat(rate);
        this.showToast('info', `Tốc độ đọc: ${this.speechRate}x`, '', 1500);
    },

    /**
     * Thay đổi giọng đọc
     */
   /**
 * Thay đổi giọng đọc
 */
        changeSpeechVoice(voiceName) {
            if (!voiceName) return;
            
            const voice = this.speechAvailableVoices.find(v => v.name === voiceName);
            if (voice) {
                this.speechVoice = voice;
                this.showToast('info', `Giọng đọc: ${voice.name}`, '', 1500);
            }
        },

    /**
     * Đọc câu tiếp theo (có áp dụng tốc độ & giọng)
     */
    readNextSentence() {
        if (!this.speechPlaying) return;
        
        if (this.speechCurrentIndex >= this.speechSentences.length) {
            this.speechPlaying = false;
            this.speechSentences = [];
            this.speechCurrentIndex = 0;
            return;
        }
        
        const sentence = this.speechSentences[this.speechCurrentIndex];
        if (!sentence) {
            this.speechCurrentIndex++;
            this.readNextSentence();
            return;
        }
        
        const utterance = new SpeechSynthesisUtterance(sentence);
        utterance.lang = 'en-US';
        utterance.rate = this.speechRate;  // 🆕 Áp dụng tốc độ
        
        // 🆕 Áp dụng giọng đọc nếu có
        if (this.speechVoice) {
            utterance.voice = this.speechVoice;
        }
        
        utterance.onend = () => {
            this.speechCurrentIndex++;
            this.readNextSentence();
        };
        
        utterance.onerror = () => {
            this.speechCurrentIndex++;
            this.readNextSentence();
        };
        
        this.speechUtterance = utterance;
        window.speechSynthesis.speak(utterance);
    },

    /**
     * Bắt đầu đọc mới từ đầu
     */
    startNewListening(text) {
        // Dừng phát âm đang chạy
        if (window.speechSynthesis.speaking) {
            window.speechSynthesis.cancel();
        }
        
        // Chia thành câu
        this.speechSentences = this.splitIntoSentences(text);
        this.speechCurrentIndex = 0;
        this.speechPlaying = true;
        
        this.readNextSentence();
    },

    /**
     * Phát / Tạm dừng / Tiếp tục
     */
    speakListeningContent() {
        const container = document.getElementById('listening-text-content');
        const text = container ? (container.innerText || container.textContent) : this.listeningContent;
        
        if (!text) return;
        
        // Nếu đang phát => tạm dừng
        if (this.speechPlaying) {
            this.pauseListeningContent();
            return;
        }
        
        // Nếu đã có dữ liệu và đang tạm dừng => tiếp tục
        if (this.speechSentences?.length > 0 && this.speechCurrentIndex > 0 && this.speechCurrentIndex < this.speechSentences.length) {
            this.resumeListeningContent();
            return;
        }
        
        // Bắt đầu đọc mới
        this.startNewListening(text);
    },

    /**
     * Tạm dừng (dừng sau câu hiện tại)
     */
    pauseListeningContent() {
        if (this.speechPlaying) {
            // UI thay đổi ngay lập tức
            this.speechPlaying = false;
            
            // Dừng phát âm
            if (window.speechSynthesis.speaking) {
                window.speechSynthesis.cancel();
            }
        }
    },

    /**
     * Tiếp tục từ câu đã dừng
     */
    resumeListeningContent() {
        if (!this.speechPlaying && this.speechSentences?.length > 0 && this.speechCurrentIndex < this.speechSentences.length) {
            this.speechPlaying = true;
            this.readNextSentence();
        }
    },

    /**
     * Dừng hẳn và reset (đọc lại từ đầu)
     */
    stopListeningContent() {
        if (window.speechSynthesis.speaking) {
            window.speechSynthesis.cancel();
        }
        this.speechPlaying = false;
        this.speechSentences = [];
        this.speechCurrentIndex = 0;
        this.speechUtterance = null;
    },

    // ─────────────────────────────────────────────
    // CÁC METHOD CŨ (giữ nguyên)
    // ─────────────────────────────────────────────

    handleTextSelection() {
        if (typeof this.currentStep !== 'undefined' && this.currentStep !== 'listening') return;
        if (this.listeningStep !== 'editor') return;
        if (this.showWordDialog || this.showEditDialog) return;
        const selection = window.getSelection();
        const selectedText = selection.toString().trim();
        if (!selectedText || selectedText.length === 0) return;
        const textContainer = document.getElementById('listening-text-content');
        if (!textContainer) return;
        try {
            const range = selection.getRangeAt(0);
            const preSelectionRange = range.cloneRange();
            preSelectionRange.selectNodeContents(textContainer);
            preSelectionRange.setEnd(range.startContainer, range.startOffset);
            const startPos = preSelectionRange.toString().length;
            const existing = this.listeningVocabularies.find(v => v.start_pos === startPos && v.word === selectedText);
            if (existing) return;
            this.currentWord = selectedText;
            this.currentStartPos = startPos;
            this.currentEndPos = startPos + selectedText.length;
            this.wordMeaning = '';
            this.showWordDialog = true;
        } catch (e) {
            console.log('Selection error:', e);
        }
    },

    updateMarkedContent(plainText) {
        if (!plainText) return;
        const tempDiv = document.createElement('div');
        tempDiv.innerHTML = plainText;
        let cleanText = tempDiv.innerText || tempDiv.textContent || plainText;
        let html = cleanText;
        const sorted = [...this.listeningVocabularies].sort((a, b) => b.start_pos - a.start_pos);
        for (const vocab of sorted) {
            const escapedWord = vocab.word.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
            const regex = new RegExp(`(${escapedWord})`, 'g');
            const markedHtml = `<mark class="listening-marked-word" 
                data-word-id="${vocab.id}"
                data-word="${vocab.word.replace(/"/g, '&quot;')}"
                data-meaning="${vocab.user_meaning.replace(/"/g, '&quot;')}"
                onclick="window.vocabListening.showWordTooltip(this)">${vocab.word}</mark>`;
            html = html.replace(regex, markedHtml);
        }
        const container = document.getElementById('listening-text-content');
        if (container) {
            container.innerHTML = html;
            this.listeningContent = cleanText;
        }
    },

    updateContentFromEditable() {
        const container = document.getElementById('listening-text-content');
        if (container) {
            this.listeningContent = container.innerText || container.textContent;
            this.markCurrentTabAsDirty();
            
            // Auto-save to localStorage (debounce)
            clearTimeout(this._saveContentTimeout);
            this._saveContentTimeout = setTimeout(() => {
                if (typeof this.saveListeningStateToLocalStorage === 'function') {
                    this.saveListeningStateToLocalStorage();
                }
            }, 500);
        }
    },

    refreshCurrentTabContent() {
        const container = document.getElementById('listening-text-content');
        if (container && this.listeningContent) {
            const plainText = this.listeningContent;
            this.updateMarkedContent(plainText);
        }
    },
};