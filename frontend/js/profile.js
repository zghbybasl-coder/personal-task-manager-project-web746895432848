// profile.js — loads the user's data, validates the forms, sends requests to the backend
const API = '../backend/profile/';

// ---------- helpers ----------
function showMessage(text, isError = false) {
  const box = document.getElementById('message');
  box.textContent = text;
  box.className = 'message' + (isError ? ' error' : '');
  box.hidden = false;
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function setError(inputId, errorId, text) {
  document.getElementById(errorId).textContent = text;
  document.getElementById(inputId).classList.toggle('invalid', text !== '');
  return text === '';          // true when there is no error
}

// fetch wrapper: if the session expired (401) go back to the login page
async function request(url, options) {
  const res = await fetch(url, options);
  if (res.status === 401) {
    window.location.href = 'index.html';
    return null;
  }
  return res.json();
}

// ---------- load current user ----------
async function loadProfile() {
  const data = await request(API + 'update.php');
  if (!data) return;
  if (!data.success) { showMessage(data.message || 'Could not load profile', true); return; }

  document.getElementById('username').value = data.user.username;
  document.getElementById('email').value = data.user.email;
  if (data.user.created_at) {
    const date = data.user.created_at.split(' ')[0];
    document.getElementById('memberSince').textContent = 'Member since ' + date;
  }
}

// ---------- profile form ----------
function validateProfile() {
  const username = document.getElementById('username').value.trim();
  const email = document.getElementById('email').value.trim();
  const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  const okName = setError('username', 'usernameError',
    username.length < 3 ? 'Username must be at least 3 characters' : '');
  const okEmail = setError('email', 'emailError',
    !emailPattern.test(email) ? 'Enter a valid email address' : '');
  return okName && okEmail;
}

async function saveProfile(event) {
  event.preventDefault();                 // stop the browser's normal form submit
  if (!validateProfile()) return;

  const data = await request(API + 'update.php', {
    method: 'POST',
    body: new URLSearchParams({
      username: document.getElementById('username').value.trim(),
      email: document.getElementById('email').value.trim(),
    }),
  });
  if (!data) return;
  showMessage(data.message, !data.success);
}

// ---------- password form ----------
function validatePassword() {
  const oldPass = document.getElementById('old_password').value;
  const newPass = document.getElementById('new_password').value;
  const confirm = document.getElementById('confirm_password').value;

  const okOld = setError('old_password', 'oldError', oldPass === '' ? 'Enter your old password' : '');
  const okNew = setError('new_password', 'newError',
    newPass.length < 8 ? 'New password must be at least 8 characters' : '');
  const okConfirm = setError('confirm_password', 'confirmError',
    confirm !== newPass ? 'Passwords do not match' : '');
  return okOld && okNew && okConfirm;
}

async function changePassword(event) {
  event.preventDefault();
  if (!validatePassword()) return;

  const data = await request(API + 'change_password.php', {
    method: 'POST',
    body: new URLSearchParams({
      old_password: document.getElementById('old_password').value,
      new_password: document.getElementById('new_password').value,
      confirm_password: document.getElementById('confirm_password').value,
    }),
  });
  if (!data) return;
  showMessage(data.message, !data.success);
  if (data.success) document.getElementById('passwordForm').reset();
}

// ---------- start ----------
document.addEventListener('DOMContentLoaded', () => {
  document.getElementById('profileForm').addEventListener('submit', saveProfile);
  document.getElementById('passwordForm').addEventListener('submit', changePassword);
  loadProfile();
});
