<?php
// index.php - Enhanced Login with Accessibility
session_start();

// Handle logout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'])) {
    $_SESSION['username'] = $_POST['username'] ?? 'User';
    $_SESSION['login_time'] = time();
    header('Location: profile.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Accessible AI Coding Assistant - Login</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <meta name="description" content="Accessible AI Coding Assistant for developers with special needs. Supports visual, auditory, motor, and cognitive accessibility.">
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <!-- Skip links for keyboard navigation -->
  <a class="skip-link" href="#main">Skip to main content</a>
  <a class="skip-link" href="#login-form">Skip to login form</a>

  <!-- Screen reader announcer -->
  <div id="sr-announcer" class="sr-only" role="status" aria-live="polite" aria-atomic="true"></div>

  <!-- Accessibility Quick Settings (visible before login) -->
  <div class="pre-login-accessibility" role="region" aria-label="Quick accessibility settings">
    <button id="quick-contrast" onclick="toggleQuickContrast()" 
            aria-label="Toggle high contrast mode"
            class="quick-access-btn">
      <span aria-hidden="true">🎨</span>
      <span class="sr-only">High Contrast</span>
    </button>
    <button id="quick-font" onclick="adjustQuickFont()" 
            aria-label="Increase font size"
            class="quick-access-btn">
      <span aria-hidden="true">🔤</span>
      <span class="sr-only">Larger Text</span>
    </button>
    <button id="quick-reader" onclick="enableScreenReader()" 
            aria-label="Enable screen reader assistance"
            class="quick-access-btn">
      <span aria-hidden="true">🔊</span>
      <span class="sr-only">Screen Reader</span>
    </button>
  </div>

  <main id="main" class="centered">
    <section class="card login-card" aria-labelledby="login-heading" role="region">
      
      <!-- Logo/Header with Description -->
      <div class="login-header">
        <h1 id="login-heading">Accessible AI Coding Assistant</h1>
        <p class="tagline">Inclusive programming support for all developers</p>
      </div>

      <!-- Accessibility Features Notice -->
      <div class="features-notice" role="complementary" aria-label="Accessibility features">
        <h2 class="sr-only">Available Accessibility Features</h2>
        <ul class="features-list" role="list">
          <li><span aria-hidden="true">👁️</span> <strong>Visual Support:</strong> High contrast, adjustable fonts, screen magnification</li>
          <li><span aria-hidden="true">🔊</span> <strong>Audio Support:</strong> Text-to-speech, audio navigation, voice input</li>
          <li><span aria-hidden="true">⌨️</span> <strong>Motor Support:</strong> Keyboard-only navigation, large touch targets, voice control</li>
          <li><span aria-hidden="true">🧠</span> <strong>Cognitive Support:</strong> Simplified explanations, step-by-step guidance, visual aids</li>
        </ul>
      </div>

      <!-- Login Form -->
      <form id="login-form" action="index.php" method="post" aria-describedby="login-desc" novalidate>
        <!-- <p id="login-desc" class="form-description">
          Enter your credentials to access the AI coding assistant. 
          This demo accepts any username and password for testing purposes.
        </p> -->

        <!-- Username Field -->
        <div class="form-group">
          <label for="username">
            Username
            <span class="required" aria-label="required">*</span>
          </label>
          <input 
            id="username" 
            name="username" 
            type="text" 
            aria-label="Username input field" 
            aria-required="true"
            aria-describedby="username-help"
            required 
            autocomplete="username"
            placeholder="Enter your username" />
          <!-- <p id="username-help" class="field-help">Your username for accessing the assistant</p> -->
        </div>

        <!-- Password Field -->
        <div class="form-group">
          <label for="password">
            Password
            <span class="required" aria-label="required">*</span>
          </label>
          <div class="password-wrapper">
            <input 
              id="password" 
              name="password" 
              type="password" 
              aria-label="Password input field" 
              aria-required="true"
              aria-describedby="password-help"
              required 
              autocomplete="current-password"
              placeholder="Enter your password" />
            <button 
              type="button" 
              id="toggle-password" 
              onclick="togglePasswordVisibility()"
              aria-label="Show password"
              aria-pressed="false"
              class="password-toggle">
              <span id="eye-icon" aria-hidden="true">👁️</span>
            </button>
          </div>
          <!-- <p id="password-help" class="field-help">Your secure password</p> -->
        </div>

        <!-- Remember Me Option -->
        <div class="form-group checkbox-group">
          <input 
            type="checkbox" 
            id="remember" 
            name="remember"
            aria-describedby="remember-help">
          <label for="remember">Remember me on this device</label>
          <p id="remember-help" class="field-help sr-only">Check this to stay logged in</p>
        </div>

        <!-- Error Message Container -->
        <div id="error-message" class="error-message hidden" role="alert" aria-live="assertive">
          <span aria-hidden="true">⚠️</span>
          <span id="error-text"></span>
        </div>

        <!-- Submit Button -->
        <button id="login-btn" type="submit" class="primary-btn full-width">
          <span aria-hidden="true">🚀</span> Login to Assistant
        </button>

        <!-- Alternative Login Methods -->
        <div class="alt-login" role="region" aria-label="Alternative login methods">
          <p class="divider"><span>or</span></p>
          <button type="button" onclick="useDemoAccount()" class="secondary-btn full-width">
            <span aria-hidden="true">🎭</span> Use Demo Account
          </button>
        </div>

      </form>

      <!-- Additional Information -->
      <div class="login-footer">
        <p class="muted small">
          Demo mode - Any credentials will work. 
          After login, you'll select an accessibility profile tailored to your needs.
        </p>
        <div class="footer-links">
          <a href="#" onclick="showAccessibilityInfo(); return false;">
            <span aria-hidden="true">ℹ️</span> Accessibility Information
          </a>
          <a href="#" onclick="showKeyboardShortcuts(); return false;">
            <span aria-hidden="true">⌨️</span> Keyboard Shortcuts
          </a>
        </div>
      </div>

      <!-- Keyboard Shortcuts Reminder -->
      <div class="keyboard-hints" role="complementary" aria-label="Keyboard navigation hints">
        <h3 class="sr-only">Keyboard Shortcuts</h3>
        <p class="small muted">
          <strong>Navigation shortcuts:</strong> 
          <kbd>1</kbd> Username field | 
          <kbd>2</kbd> Password field | 
          <kbd>3</kbd> Login button | 
          <kbd>Enter</kbd> Submit form
        </p>
      </div>

    </section>
  </main>

  <!-- Footer -->
  <footer class="login-page-footer" role="contentinfo">
    <p class="muted small">
      © 2024 Accessible AI Coding Assistant | 
      <a href="#" onclick="showPrivacyPolicy(); return false;">Privacy Policy</a> | 
      <a href="#" onclick="showAccessibilityStatement(); return false;">Accessibility Statement</a>
    </p>
  </footer>

  <!-- Modals -->
  
  <!-- Accessibility Info Modal -->
  <div id="accessibility-modal" class="modal hidden" role="dialog" aria-modal="true" aria-labelledby="acc-modal-title">
    <div class="modal-content">
      <h2 id="acc-modal-title">Accessibility Features</h2>
      <div class="modal-body">
        <p>This application is designed following WCAG 2.1 Level AA standards and includes:</p>
        <ul>
          <li><strong>Visual Accessibility:</strong> High contrast modes, adjustable font sizes (14-28px), screen magnification (50-200%), color blind friendly palettes</li>
          <li><strong>Auditory Accessibility:</strong> Text-to-speech with adjustable speed, audio navigation cues, transcripts for all spoken content</li>
          <li><strong>Motor Accessibility:</strong> Full keyboard navigation, large touch targets (44x44px minimum), voice input, sticky keys support</li>
          <li><strong>Cognitive Accessibility:</strong> Simplified language mode, step-by-step instructions, distraction-free mode, visual aids and diagrams</li>
          <li><strong>Deaf/Hard of Hearing:</strong> Subtitles, visual feedback, sign language glossary videos</li>
        </ul>
        <p>After login, you can customize all these features in your profile settings.</p>
      </div>
      <button onclick="closeModal('accessibility-modal')" class="primary-btn">Got it</button>
    </div>
  </div>

  <!-- Keyboard Shortcuts Modal -->
  <div id="shortcuts-modal" class="modal hidden" role="dialog" aria-modal="true" aria-labelledby="shortcuts-modal-title">
    <div class="modal-content">
      <h2 id="shortcuts-modal-title">Keyboard Shortcuts</h2>
      <div class="modal-body">
        <h3>Login Page Navigation</h3>
        <ul class="shortcuts-list">
          <li><kbd>1</kbd> - Focus username field</li>
          <li><kbd>2</kbd> - Focus password field</li>
          <li><kbd>3</kbd> - Focus login button</li>
          <li><kbd>Tab</kbd> - Move to next element</li>
          <li><kbd>Shift + Tab</kbd> - Move to previous element</li>
          <li><kbd>Enter</kbd> - Submit form</li>
          <li><kbd>Space</kbd> - Toggle checkboxes</li>
          <li><kbd>Esc</kbd> - Close dialogs</li>
        </ul>
        <h3>Accessibility Quick Access</h3>
        <ul class="shortcuts-list">
          <li><kbd>Alt + C</kbd> - Toggle high contrast</li>
          <li><kbd>Alt + F</kbd> - Increase font size</li>
          <li><kbd>Alt + R</kbd> - Enable screen reader</li>
        </ul>
      </div>
      <button onclick="closeModal('shortcuts-modal')" class="primary-btn">Close</button>
    </div>
  </div>

  <script>
    // State
    let screenReaderActive = false;
    let fontSize = 16;
    const synth = window.speechSynthesis || null;

    // Announce for screen readers
    function announce(message, priority = 'polite') {
      const announcer = document.getElementById('sr-announcer');
      if (announcer) {
        announcer.setAttribute('aria-live', priority);
        announcer.textContent = message;
        setTimeout(() => announcer.textContent = '', 100);
      }
    }

    // Speak text
    function speak(text) {
      if (!synth || !screenReaderActive) return;
      synth.cancel();
      const utterance = new SpeechSynthesisUtterance(text);
      utterance.rate = 1.0;
      synth.speak(utterance);
    }

    // Quick accessibility toggles
    function toggleQuickContrast() {
      document.body.classList.toggle('high-contrast');
      const active = document.body.classList.contains('high-contrast');
      document.getElementById('quick-contrast').setAttribute('aria-pressed', active);
      announce(active ? 'High contrast enabled' : 'High contrast disabled');
      speak(active ? 'High contrast mode enabled' : 'High contrast mode disabled');
    }

    function adjustQuickFont() {
      fontSize = fontSize >= 24 ? 16 : fontSize + 2;
      document.documentElement.style.setProperty('--base-font-size', fontSize + 'px');
      announce(`Font size set to ${fontSize} pixels`);
      speak(`Font size ${fontSize} pixels`);
    }

    function enableScreenReader() {
      screenReaderActive = !screenReaderActive;
      document.getElementById('quick-reader').setAttribute('aria-pressed', screenReaderActive);
      
      if (screenReaderActive) {
        if (!synth) {
          alert('Text-to-speech not supported in this browser');
          return;
        }
        speak('Screen reader assistance enabled. I will read content as you navigate.');
        announce('Screen reader assistance enabled');
        addFocusReaders();
      } else {
        speak('Screen reader assistance disabled');
        removeFocusReaders();
      }
    }

    function addFocusReaders() {
      document.querySelectorAll('input, button, a, label').forEach(el => {
        el._speakHandler = function() {
          const text = el.getAttribute('aria-label') || el.innerText || el.placeholder || '';
          if (text) speak(text);
        };
        el.addEventListener('focus', el._speakHandler);
      });
    }

    function removeFocusReaders() {
      document.querySelectorAll('input, button, a, label').forEach(el => {
        if (el._speakHandler) {
          el.removeEventListener('focus', el._speakHandler);
          delete el._speakHandler;
        }
      });
    }

    // Password visibility toggle
    function togglePasswordVisibility() {
      const passwordField = document.getElementById('password');
      const toggleBtn = document.getElementById('toggle-password');
      const eyeIcon = document.getElementById('eye-icon');
      
      if (passwordField.type === 'password') {
        passwordField.type = 'text';
        toggleBtn.setAttribute('aria-label', 'Hide password');
        toggleBtn.setAttribute('aria-pressed', 'true');
        eyeIcon.textContent = '👁️‍🗨️';
        announce('Password is now visible');
      } else {
        passwordField.type = 'password';
        toggleBtn.setAttribute('aria-label', 'Show password');
        toggleBtn.setAttribute('aria-pressed', 'false');
        eyeIcon.textContent = '👁️';
        announce('Password is now hidden');
      }
    }

    // Demo account
    function useDemoAccount() {
      document.getElementById('username').value = 'demo_user';
      document.getElementById('password').value = 'demo123';
      announce('Demo account credentials filled in');
      speak('Demo account credentials have been filled in. Press Enter to login.');
      document.getElementById('login-btn').focus();
    }

    // Form validation
    document.getElementById('login-form').addEventListener('submit', function(e) {
      const username = document.getElementById('username').value.trim();
      const password = document.getElementById('password').value.trim();
      const errorMsg = document.getElementById('error-message');
      const errorText = document.getElementById('error-text');

      if (!username || !password) {
        e.preventDefault();
        errorText.textContent = 'Please fill in both username and password fields.';
        errorMsg.classList.remove('hidden');
        announce('Error: Please fill in both username and password', 'assertive');
        speak('Please fill in both username and password fields');
        
        if (!username) {
          document.getElementById('username').focus();
        } else {
          document.getElementById('password').focus();
        }
        return false;
      }

      errorMsg.classList.add('hidden');
      announce('Logging in, please wait');
      speak('Logging in to your account');
    });

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
      // Number keys for quick navigation
      if (e.key === '1' && !e.altKey) {
        e.preventDefault();
        document.getElementById('username').focus();
      } else if (e.key === '2' && !e.altKey) {
        e.preventDefault();
        document.getElementById('password').focus();
      } else if (e.key === '3' && !e.altKey) {
        e.preventDefault();
        document.getElementById('login-btn').focus();
      }
      
      // Alt key combinations
      if (e.altKey) {
        switch(e.key.toLowerCase()) {
          case 'c':
            e.preventDefault();
            toggleQuickContrast();
            break;
          case 'f':
            e.preventDefault();
            adjustQuickFont();
            break;
          case 'r':
            e.preventDefault();
            enableScreenReader();
            break;
        }
      }

      // Escape to close modals
      if (e.key === 'Escape') {
        document.querySelectorAll('.modal:not(.hidden)').forEach(modal => {
          modal.classList.add('hidden');
        });
      }
    });

    // Modal functions
    function showAccessibilityInfo() {
      const modal = document.getElementById('accessibility-modal');
      modal.classList.remove('hidden');
      modal.querySelector('button').focus();
      announce('Accessibility information dialog opened');
    }

    function showKeyboardShortcuts() {
      const modal = document.getElementById('shortcuts-modal');
      modal.classList.remove('hidden');
      modal.querySelector('button').focus();
      announce('Keyboard shortcuts dialog opened');
    }

    function showPrivacyPolicy() {
      alert('Privacy Policy: This is a demo application. No data is stored or transmitted.');
    }

    function showAccessibilityStatement() {
      alert('This application meets WCAG 2.1 Level AA standards. For assistance, contact support@example.com');
    }

    function closeModal(id) {
      const modal = document.getElementById(id);
      modal.classList.add('hidden');
      announce('Dialog closed');
    }

    // Click outside modal to close
    document.querySelectorAll('.modal').forEach(modal => {
      modal.addEventListener('click', function(e) {
        if (e.target === modal) {
          closeModal(modal.id);
        }
      });
    });

    // Auto-focus username on load
    window.addEventListener('load', function() {
      setTimeout(() => {
        document.getElementById('username').focus();
      }, 100);
    });
  </script>
</body>
</html>