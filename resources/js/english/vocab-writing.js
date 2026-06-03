/**
 * vocab-writing.js
 * Module Writing tổng hợp.
 *
 * Thứ tự spread quan trọng: writing-core phải ở CUỐI để không bị override.
 */
window.vocabWriting = {
    ...(window.writingState || {}),
    ...(window.writingOptions || {}),
    ...(window.writingRun || {}),
    ...(window.writingResult || {}),
    ...(window.writingHistory || {}),
    ...(window.writingCore || {}), // writing-core ở cuối để giữ methods chính
};