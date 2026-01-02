<?php
// profile.php - 4 Accessibility Profiles Only
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}

$username = htmlspecialchars($_SESSION['username']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['profile'])) {
    $profile = $_POST['profile'];
    $_SESSION['profile'] = $profile;
    $_SESSION['profile_selected_at'] = time();
    
    // Route to specialized assistant page based on profile
    switch($profile) {
        case 'visual':
            header('Location: assistant_visual.php');
            break;
        case 'motor':
            header('Location: assistant_motor.php');
            break;
        case 'cognitive':
            header('Location: assistant_cognitive.php');
            break;
        case 'deaf':
            header('Location: assistant_deaf.php');
            break;
        default:
            header('Location: assistant.php');
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Select Your Accessibility Profile</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <meta name="description" content="Choose an accessibility profile tailored to your needs">
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <!-- Skip links -->
  <a class="skip-link" href="#main">Skip to main content</a>
  <a class="skip-link" href="#profiles">Skip to profile selection</a>

  <!-- Screen reader announcer -->
  <div id="sr-announcer" class="sr-only" role="status" aria-live="polite" aria-atomic="true"></div>

  <!-- Quick accessibility toggles -->
  <div class="pre-login-accessibility" role="region" aria-label="Quick accessibility settings">
    <button id="quick-contrast" onclick="toggleQuickContrast()" 
            aria-label="Toggle high contrast mode"
            class="quick-access-btn">
      <span aria-hidden="true">🎨</span>
    </button>
    <button id="quick-font" onclick="adjustQuickFont()" 
            aria-label="Increase font size"
            class="quick-access-btn">
      <span aria-hidden="true">🔤</span>
    </button>
    <button id="quick-reader" onclick="enableScreenReader()" 
            aria-label="Enable screen reader assistance"
            class="quick-access-btn">
      <span aria-hidden="true">🔊</span>
    </button>
  </div>

  <main id="main" class="centered">
    <section class="card profile-selection-card" aria-labelledby="profile-heading" role="region">
      
      <!-- Header -->
      <div class="profile-header">
        <h1 id="profile-heading">Welcome, <?= $username ?>!</h1>
        <p class="tagline">Choose your accessibility profile to personalize your experience</p>
      </div>

      <!-- Profile Information -->
      <div class="profile-info" role="complementary" aria-label="Profile selection information">
        <p>
          Select the profile that best matches your needs. Each profile automatically configures 
          the interface with optimal settings. You can further customize any setting after selection.
        </p>
      </div>

      <!-- Profile Selection Form -->
      <form id="profile-form" method="post" action="profile.php" aria-describedby="profile-instructions">
        
        <p id="profile-instructions" class="sr-only">
          Choose one of the following accessibility profiles. Use Tab to navigate, Enter to select, 
          or press the keyboard shortcut shown for each profile.
        </p>

        <div id="profiles" class="profiles-grid" role="group" aria-label="Accessibility profiles">
          
          <!-- Visual Impairment Profile -->
          <div class="profile-card" role="listitem">
            <button 
              type="submit" 
              name="profile" 
              value="visual" 
              class="profile-btn"
              aria-describedby="visual-desc"
              data-shortcut="v">
              
              <div class="profile-icon" aria-hidden="true">
                <span class="icon-large">👁️</span>
              </div>
              
              <div class="profile-content">
                <h2 class="profile-title">
                  Visual Impairment Mode
                  <span class="keyboard-hint" aria-label="Press V to select">Press <kbd>V</kbd></span>
                </h2>
                
                <p id="visual-desc" class="profile-description">
                  For users with low vision, partial sight, or blindness
                </p>
                
                <ul class="feature-list" role="list">
                  <li><span aria-hidden="true">✓</span> High contrast mode enabled</li>
                  <li><span aria-hidden="true">✓</span> Large fonts (20px default)</li>
                  <li><span aria-hidden="true">✓</span> Screen magnification (120%)</li>
                  <li><span aria-hidden="true">✓</span> Screen reader assistance</li>
                  <li><span aria-hidden="true">✓</span> Audio navigation cues</li>
                  <li><span aria-hidden="true">✓</span> Enhanced focus indicators</li>
                </ul>
              </div>
            </button>
          </div>

          <!-- Motor Impairment Profile -->
          <div class="profile-card" role="listitem">
            <button 
              type="submit" 
              name="profile" 
              value="motor" 
              class="profile-btn"
              aria-describedby="motor-desc"
              data-shortcut="m">
              
              <div class="profile-icon" aria-hidden="true">
                <span class="icon-large">⌨️</span>
              </div>
              
              <div class="profile-content">
                <h2 class="profile-title">
                  Mobility Impairment Mode
                  <span class="keyboard-hint" aria-label="Press M to select">Press <kbd>M</kbd></span>
                </h2>
                
                <p id="motor-desc" class="profile-description">
                  For users with limited dexterity, arthritis, tremor, or who rely on keyboard-only navigation
                </p>
                
                <ul class="feature-list" role="list">
                  <li><span aria-hidden="true">✓</span> Keyboard-only navigation</li>
                  <li><span aria-hidden="true">✓</span> Large interactive elements (56px)</li>
                  <li><span aria-hidden="true">✓</span> Voice input enabled</li>
                  <li><span aria-hidden="true">✓</span> Click delay prevention (300ms)</li>
                  <li><span aria-hidden="true">✓</span> Sticky keys support</li>
                  <li><span aria-hidden="true">✓</span> Hover assistance</li>
                </ul>
              </div>
            </button>
          </div>

          <!-- Cognitive Support Profile -->
          <div class="profile-card" role="listitem">
            <button 
              type="submit" 
              name="profile" 
              value="cognitive" 
              class="profile-btn"
              aria-describedby="cognitive-desc"
              data-shortcut="c">
              
              <div class="profile-icon" aria-hidden="true">
                <span class="icon-large">🧠</span>
              </div>
              
              <div class="profile-content">
                <h2 class="profile-title">
                  Cognitive Support Mode
                  <span class="keyboard-hint" aria-label="Press C to select">Press <kbd>C</kbd></span>
                </h2>
                
                <p id="cognitive-desc" class="profile-description">
                  For users who benefit from simplified content, step-by-step guidance, or are new to programming
                </p>
                
                <ul class="feature-list" role="list">
                  <li><span aria-hidden="true">✓</span> Simplified explanations</li>
                  <li><span aria-hidden="true">✓</span> Step-by-step mode</li>
                  <li><span aria-hidden="true">✓</span> Reading mode enabled</li>
                  <li><span aria-hidden="true">✓</span> Enhanced visual aids</li>
                  <li><span aria-hidden="true">✓</span> Distraction-free interface</li>
                  <li><span aria-hidden="true">✓</span> Beginner-friendly templates</li>
                </ul>
              </div>
            </button>
          </div>

          <!-- Deaf/Hard of Hearing Profile -->
          <div class="profile-card" role="listitem">
            <button 
              type="submit" 
              name="profile" 
              value="deaf" 
              class="profile-btn"
              aria-describedby="deaf-desc"
              data-shortcut="d">
              
              <div class="profile-icon" aria-hidden="true">
                <span class="icon-large">👂</span>
              </div>
              
              <div class="profile-content">
                <h2 class="profile-title">
                  Deaf / Hard-of-Hearing Mode
                  <span class="keyboard-hint" aria-label="Press D to select">Press <kbd>D</kbd></span>
                </h2>
                
                <p id="deaf-desc" class="profile-description">
                  For users who are deaf, hard of hearing, or prefer visual communication
                </p>
                
                <ul class="feature-list" role="list">
                  <li><span aria-hidden="true">✓</span> Subtitles and transcripts</li>
                  <li><span aria-hidden="true">✓</span> Sign language glossary</li>
                  <li><span aria-hidden="true">✓</span> Visual feedback enhanced</li>
                  <li><span aria-hidden="true">✓</span> Image-oriented content</li>
                  <li><span aria-hidden="true">✓</span> Vibration alerts (mobile)</li>
                  <li><span aria-hidden="true">✓</span> Text-based communication</li>
                </ul>
              </div>
            </button>
          </div>

        </div>

        <!-- Additional Help Text -->
        <div class="selection-help" role="complementary" aria-label="Selection help">
          <p class="muted">
            <strong>Navigation Tips:</strong> 
            Use <kbd>Tab</kbd> to move between profiles, <kbd>Enter</kbd> or <kbd>Space</kbd> to select, 
            or press the letter key shown on each profile card.
          </p>
          <p class="muted">
            Don't worry - you can change your profile or customize individual settings anytime after logging in.
          </p>
        </div>

      </form>

      <!-- Profile Comparison Link -->
      <div class="profile-footer">
        <button onclick="showProfileComparison()" class="link-btn">
          <span aria-hidden="true">📊</span> Compare All Profiles
        </button>
        <button onclick="showAccessibilityGuide()" class="link-btn">
          <span aria-hidden="true">📖</span> Accessibility Guide
        </button>
      </div>

    </section>
  </main>

  <!-- Comparison Modal -->
  <div id="comparison-modal" class="modal hidden" role="dialog" aria-modal="true" aria-labelledby="comparison-title">
    <div class="modal-content modal-wide">
      <h2 id="comparison-title">Profile Comparison</h2>
      <div class="modal-body">
        <table class="comparison-table">
          <thead>
            <tr>
              <th scope="col">Feature</th>
              <th scope="col">Visual</th>
              <th scope="col">Motor</th>
              <th scope="col">Cognitive</th>
              <th scope="col">Deaf/HoH</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <th scope="row">High Contrast</th>
              <td>✓</td><td>—</td><td>—</td><td>—</td>
            </tr>
            <tr>
              <th scope="row">Large Fonts</th>
              <td>✓</td><td>—</td><td>—</td><td>—</td>
            </tr>
            <tr>
              <th scope="row">Screen Reader</th>
              <td>✓</td><td>—</td><td>—</td><td>—</td>
            </tr>
            <tr>
              <th scope="row">Large Buttons</th>
              <td>—</td><td>✓</td><td>—</td><td>—</td>
            </tr>
            <tr>
              <th scope="row">Voice Input</th>
              <td>—</td><td>✓</td><td>—</td><td>—</td>
            </tr>
            <tr>
              <th scope="row">Simplified Mode</th>
              <td>—</td><td>—</td><td>✓</td><td>—</td>
            </tr>
            <tr>
              <th scope="row">Step-by-Step</th>
              <td>—</td><td>—</td><td>✓</td><td>—</td>
            </tr>
            <tr>
              <th scope="row">Subtitles</th>
              <td>—</td><td>—</td><td>—</td><td>✓</td>
            </tr>
            <tr>
              <th scope="row">Sign Language</th>
              <td>—</td><td>—</td><td>—</td><td>✓</td>
            </tr>
          </tbody>
        </table>
      </div>
      <button onclick="closeModal('comparison-modal')" class="primary-btn">Close</button>
    </div>
  </div>

  <!-- Accessibility Guide Modal -->
  <div id="guide-modal" class="modal hidden" role="dialog" aria-modal="true" aria-labelledby="guide-title">
    <div class="modal-content">
      <h2 id="guide-title">Accessibility Guide</h2>
      <div class="modal-body">
        <h3>Choosing the Right Profile</h3>
        <p>Select the profile that best matches your primary needs:</p>
        
        <h4>Visual Impairment</h4>
        <p>Best for users with low vision, partial sight, or blindness. Includes screen reader support, high contrast, and magnification.</p>
        
        <h4>Motor Impairment</h4>
        <p>Ideal for users with limited dexterity, tremors, arthritis, or who rely on keyboard-only navigation. Features large touch targets and voice control.</p>
        
        <h4>Cognitive Support / Beginner</h4>
        <p>Helps users who benefit from simplified language, clear structure, and step-by-step instructions. Also perfect for programming beginners.</p>
        
        <h4>Deaf/Hard of Hearing</h4>
        <p>Provides visual alternatives to audio content with subtitles, transcripts, and sign language support.</p>
        
        <p class="muted"><strong>Remember:</strong> All features can be customized after selecting your profile.</p>
      </div>
      <button onclick="closeModal('guide-modal')" class="primary-btn">Close</button>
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

    // Quick accessibility functions
    function toggleQuickContrast() {
      document.body.classList.toggle('high-contrast');
      const active = document.body.classList.contains('high-contrast');
      document.getElementById('quick-contrast').setAttribute('aria-pressed', active);
      announce(active ? 'High contrast enabled' : 'High contrast disabled');
    }

    function adjustQuickFont() {
      fontSize = fontSize >= 24 ? 16 : fontSize + 2;
      document.documentElement.style.setProperty('--base-font-size', fontSize + 'px');
      announce(`Font size set to ${fontSize} pixels`);
    }

    function enableScreenReader() {
      screenReaderActive = !screenReaderActive;
      document.getElementById('quick-reader').setAttribute('aria-pressed', screenReaderActive);
      
      if (screenReaderActive) {
        if (!synth) {
          alert('Text-to-speech not supported in this browser');
          return;
        }
        speak('Screen reader assistance enabled.');
        announce('Screen reader assistance enabled');
      } else {
        announce('Screen reader assistance disabled');
      }
    }

    // Profile hover effects with speech
    document.querySelectorAll('.profile-btn').forEach(btn => {
      btn.addEventListener('mouseenter', function() {
        if (screenReaderActive) {
          const title = this.querySelector('.profile-title').textContent.trim();
          speak(title);
        }
      });

      btn.addEventListener('focus', function() {
        const description = this.getAttribute('aria-describedby');
        const descText = document.getElementById(description).textContent;
        announce(`${this.querySelector('.profile-title').textContent.trim()}. ${descText}`);
      });
    });

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
      const map = {
        'v': 'visual',
        'm': 'motor',
        'c': 'cognitive',
        'd': 'deaf'
      };
      
      const key = e.key.toLowerCase();
      
      if (map[key] && !e.altKey && !e.ctrlKey) {
        const button = document.querySelector(`button[value="${map[key]}"]`);
        if (button) {
          e.preventDefault();
          button.focus();
          announce(`${button.querySelector('.profile-title').textContent.trim()} focused. Press Enter to select.`);
        }
      }

      // Escape to close modals
      if (e.key === 'Escape') {
        document.querySelectorAll('.modal:not(.hidden)').forEach(modal => {
          modal.classList.add('hidden');
          announce('Dialog closed');
        });
      }
    });

    // Modal functions
    function showProfileComparison() {
      const modal = document.getElementById('comparison-modal');
      modal.classList.remove('hidden');
      modal.querySelector('button').focus();
      announce('Profile comparison table opened');
    }

    function showAccessibilityGuide() {
      const modal = document.getElementById('guide-modal');
      modal.classList.remove('hidden');
      modal.querySelector('button').focus();
      announce('Accessibility guide opened');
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

    // Form submission confirmation
    document.getElementById('profile-form').addEventListener('submit', function(e) {
      const selected = e.submitter.value;
      const profileName = e.submitter.querySelector('.profile-title').textContent.trim();
      announce(`${profileName} profile selected. Loading assistant...`);
      speak(`Loading ${profileName} profile`);
    });

    // Initialize
    window.addEventListener('load', function() {
      announce('Profile selection page loaded. Choose your accessibility profile.');
      if (screenReaderActive) {
        speak('Welcome to profile selection. Use Tab to navigate profiles, or press the letter key shown for each profile.');
      }
    });
  </script>
</body>
</html>