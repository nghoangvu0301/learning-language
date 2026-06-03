// modules/chinese-listening/chinese-listening-editor.js
window.chineseListeningEditor = {
    splitIntoSentences(text) {
        // Tách câu tiếng Trung dựa trên dấu 。 ！ ？ hoặc . ! ?
        const sentences = text.match(/[^。！？.!?]+[].！？.!?]+(\s|$)/g) || [text];
        return sentences.map(s => s.trim()).filter(s => s.length > 0);
    },

    loadAvailableVoices() {
        if (!window.speechSynthesis) return;
        
        const voices = window.speechSynthesis.getVoices();
        // Lọc giọng tiếng Trung (zh-)
        this.speechAvailableVoices = voices.filter(voice => 
            voice.lang.startsWith('zh-')
        );
        
        if (!this.speechVoice && this.speechAvailableVoices.length > 0) {
            this.speechVoice = this.speechAvailableVoices.find(v => v.lang === 'zh-CN') 
                || this.speechAvailableVoices[0];
        }
    },

    preloadSpeechVoice() {
        this.loadAvailableVoices();
    },

    changeSpeechRate(rate) {
        this.speechRate = parseFloat(rate);
        this.showToast('info', `Tốc độ đọc: ${this.speechRate}x`, '', 1500);
    },

    changeSpeechVoice(voiceName) {
        if (!voiceName) return;
        
        const voice = this.speechAvailableVoices.find(v => v.name === voiceName);
        if (voice) {
            this.speechVoice = voice;
            this.showToast('info', `Giọng đọc: ${voice.name}`, '', 1500);
        }
    },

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
        utterance.lang = 'zh-CN';
        utterance.rate = this.speechRate;
        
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

    startNewListening(text) {
        if (window.speechSynthesis.speaking) {
            window.speechSynthesis.cancel();
        }
        
        this.speechSentences = this.splitIntoSentences(text);
        this.speechCurrentIndex = 0;
        this.speechPlaying = true;
        
        this.readNextSentence();
    },

    speakListeningContent() {
        const container = document.getElementById('listening-text-content');
        const text = container ? (container.innerText || container.textContent) : this.listeningContent;
        
        if (!text) return;
        
        if (this.speechPlaying) {
            this.pauseListeningContent();
            return;
        }
        
        if (this.speechSentences?.length > 0 && this.speechCurrentIndex > 0 && this.speechCurrentIndex < this.speechSentences.length) {
            this.resumeListeningContent();
            return;
        }
        
        this.startNewListening(text);
    },

    pauseListeningContent() {
        if (this.speechPlaying) {
            this.speechPlaying = false;
            if (window.speechSynthesis.speaking) {
                window.speechSynthesis.cancel();
            }
        }
    },

    resumeListeningContent() {
        if (!this.speechPlaying && this.speechSentences?.length > 0 && this.speechCurrentIndex < this.speechSentences.length) {
            this.speechPlaying = true;
            this.readNextSentence();
        }
    },

    stopListeningContent() {
        if (window.speechSynthesis.speaking) {
            window.speechSynthesis.cancel();
        }
        this.speechPlaying = false;
        this.speechSentences = [];
        this.speechCurrentIndex = 0;
        this.speechUtterance = null;
    },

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
                onclick="window.chineseListening.showWordTooltip(this)">${vocab.word}</mark>`;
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
