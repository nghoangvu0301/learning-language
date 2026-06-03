// modules/chinese-exercise.js
// ─────────────────────────────────────────────
// MERGE ALL CHINESE EXERCISE SUBMODULES
// ─────────────────────────────────────────────

window.chineseExercise = {
    ...window.chineseExerciseCore,
    ...window.chineseExerciseMcq,
    ...window.chineseExerciseFill,
    ...window.chineseExercisePending,
    ...window.chineseExerciseHistory,
    ...window.chineseExerciseNavigation,
    ...window.chineseExerciseUi,
};
