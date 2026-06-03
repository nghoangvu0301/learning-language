/**
 * writing-result.js
 * Chỉ giữ method đặc thù: getWritingSegmentWords
 */
window.writingResult = {
    getWritingSegmentWords(segment, segIndex) {
        if (!segment?.original) {
            return [];
        }

        const words = String(segment.original).split(/\s+/);
        const result = [];
        let blankPos = 0;

        words.forEach(rawWord => {
            const cleanWord = rawWord.replace(/[^a-zA-Z\'-]/g, '').toLowerCase();
            const blank = Array.isArray(segment.blanks) && blankPos < segment.blanks.length
                ? segment.blanks[blankPos]
                : null;

            const isBlank = blank && cleanWord === String(blank.correct_word || '').toLowerCase();

            if (isBlank) {
                const answer = Array.isArray(this.writingAnswers)
                    ? this.writingAnswers.find(a =>
                        a.segment_index === segIndex &&
                        a.blank_index === blank.index
                    )
                    : null;

                result.push({
                    word: rawWord,
                    isBlank: true,
                    isCorrect: answer ? Boolean(answer.is_correct) : false,
                    userWord: answer ? (answer.user_word || '') : '',
                    correctWord: blank.correct_word,
                });

                blankPos++;
            } else {
                result.push({
                    word: rawWord,
                    isBlank: false,
                });
            }
        });

        return result;
    },
};