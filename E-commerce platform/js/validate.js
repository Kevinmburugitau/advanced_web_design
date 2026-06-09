// ─────────────────────────────────────────────────────────────
// validate.js — Client-side validation for register.html
// This runs IN THE BROWSER. It is UX, not security.
// The server (process_register.php) validates again independently.
// ─────────────────────────────────────────────────────────────

const form          = document.getElementById('registerForm');
const emailInput    = document.getElementById('email');
const passwordInput = document.getElementById('password');
const emailError    = document.getElementById('emailError');
const passwordError = document.getElementById('passwordError');
const toggleBtn     = document.getElementById('togglePassword');
const strengthFill  = document.getElementById('strengthFill');
const strengthLabel = document.getElementById('strengthLabel');

// ── Real name validation ──────────────────────────────────────────
function isValidName(name) {
  // Name must be 2-50 chars, letters and spaces only
  return /^[A-Za-z\s]{2,50}$/.test(name);
}

// ── Email validation ──────────────────────────────────────────
function isValidEmail(email) {
  // Regex breakdown:
  //  ^[^\s@]+   → one or more chars that are NOT space or @
  //  @          → literal @
  //  [^\s@]+    → domain name
  //  \.         → literal dot
  //  [^\s@]+$   → TLD (com, org, etc.)
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

// ── Password strength scorer ──────────────────────────────────
function scorePassword(password) {
  let score = 0;
  if (password.length >= 8)           score++; // length
  if (/[0-9]/.test(password))         score++; // digit
  if (/[A-Z]/.test(password))         score++; // uppercase
  if (/[^A-Za-z0-9]/.test(password))  score++; // special char

  const labels = ['',  'Weak',   'Fair',     'Good',     'Strong'  ];
  const colors = ['',  '#ef4444','#f97316',  '#22c55e',  '#6366f1' ];

  strengthFill.style.width      = (score / 4 * 100) + '%';
  strengthFill.style.background = colors[score] || 'transparent';
  strengthLabel.textContent     = `Password strength: ${labels[score] || '—'}`;

  return score;
}

// ── Live feedback as user types ───────────────────────────────
passwordInput.addEventListener('input', () => {
  scorePassword(passwordInput.value);
});

// ── Show / hide password ──────────────────────────────────────
toggleBtn.addEventListener('click', () => {
  const hidden = passwordInput.type === 'password';
  passwordInput.type    = hidden ? 'text' : 'password';
  toggleBtn.textContent = hidden ? '︶' : '👁';
});

// ── Form submission ───────────────────────────────────────────
form.addEventListener('submit', (e) => {
  let valid = true;

  // Validate name (not empty)
  if (!isValidName(document.getElementById('first_name').value.trim())) {
    document.getElementById('first_nameError').textContent = '⚠ First name cannot be empty.';
    valid = false;
  } else {
    document.getElementById('first_nameError').textContent = '';
  }
  if (!isValidName(document.getElementById('last_name').value.trim())) {
    document.getElementById('last_nameError').textContent = '⚠ Last name cannot be empty.';
    valid = false;
  } else {
    document.getElementById('last_nameError').textContent = '';
  }
   
  // Validate email
  if (!isValidEmail(emailInput.value.trim())) {
    emailError.textContent = '⚠ Enter a valid email address.';
    valid = false;
  } else {
    emailError.textContent = '';
  }

  // Validate password (must meet minimum bar before we allow POST)
  const pw = passwordInput.value;
  if (pw.length < 8 || !/[0-9]/.test(pw)) {
    passwordError.textContent = '⚠ Password needs 8+ characters and at least one number.';
    valid = false;
  } else {
    passwordError.textContent = '';
  }

  // If anything failed, block the form from submitting to the server
  if (!valid) {
    e.preventDefault();
  }
  // If valid === true, the form submits normally to process_register.php
});
