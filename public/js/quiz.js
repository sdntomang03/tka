/**
* quiz.js - Client-side logic untuk menampilkan soal, autosave tiap jawaban ke API,
* timer, navigasi 1-soal-per-halaman, dan recovery dari localStorage bila koneksi putus.
* Cara pakai: panggil window.quizInit(quizId, { authToken: 'Bearer ...' })
*/


const QuizClient = (function(){
// configurable
const API_BASE = '/api';
const AUTOSAVE_DEBOUNCE_MS = 600; // tunggu sebelum mengirim save (menghindari spam)
const PERIODIC_SYNC_MS = 15000; // backup periodik ke localStorage + try flush


// internal state
let quiz = null;
let attemptId = null;
let currentIndex = 0;
let answers = {}; // question_id -> payload
let pendingSaves = {}; // question_id -> timeoutId (debounce)
let authHeaders = {}; // e.g. { 'Authorization': 'Bearer ...' }
let timerInterval = null;
let remainingSeconds = 0;


// util
const el = id => document.getElementById(id);
const nowISO = () => new Date().toISOString().slice(0,19).replace('T',' ');


// LocalStorage keys
function lsKey(quizId, attemptId){ return `tka_quiz_${quizId}_attempt_${attemptId||'new'}`; }


// Network helpers
async function api(path, opts={}){
opts.headers = Object.assign({'Content-Type':'application/json'}, authHeaders || {}, opts.headers || {});
const res = await fetch(`${API_BASE}${path}`, opts);
if(!res.ok){
const text = await res.text();
const err = new Error(`HTTP ${res.status}: ${text}`);
err.status = res.status; err.body = text;
throw err;
}
// some endpoints return empty body
try{ return await res.json(); }catch(e){ return null; }
}


// create attempt on server (or recover existing at