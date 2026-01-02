<?php
// assistant.php - Enhanced version
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}
$username = htmlspecialchars($_SESSION['username']);
$profile = htmlspecialchars($_SESSION['profile'] ?? 'default');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>AI Coding Assistant</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <link rel="stylesheet" href="style.css" />
  <script defer src="script.js"></script>
</head>
<body>
  <a class="skip-link" href="#assistant-main">Skip to assistant</a>
  <a class="skip-link" href="#output">Skip to output</a>

  <!-- Persistent status announcer for screen readers -->
  <div id="sr-announcer" class="sr-only" role="status" aria-live="polite" aria-atomic="true"></div>

  <header class="topbar" role="banner">
    <div class="container">
      <h1>Accessible AI Coding Assistant</h1>
      <div class="user-info">
        <span aria-hidden="true">👤</span> 
        <span id="username"><?= $username ?></span>
        <span class="profile-badge" aria-label="Current profile"><?= ucfirst($profile) ?></span>
        <form style="display:inline" method="post" action="index.php">
          <button class="link-btn" aria-label="Logout from assistant">Logout</button>
        </form>
      </div>
    </div>
  </header>

  <main id="assistant-main" class="container-wide" role="main">
    <aside class="sidebar card" aria-labelledby="sidebar-heading" role="complementary">
      <h2 id="sidebar-heading">Accessibility Controls</h2>
      <p>Profile: <strong id="profile-label"><?= ucfirst($profile) ?></strong></p>

      <!-- Visual Accessibility -->
      <fieldset class="control-group" aria-labelledby="visual-heading">
        <legend id="visual-heading">Visual Settings</legend>
        
        <button id="btn-contrast" onclick="toggleContrast()" aria-pressed="false" class="control-btn">
          <span aria-hidden="true">🎨</span> High Contrast Mode
        </button>
        
        <div class="font-size-control">
          <label for="font-slider">Font Size</label>
          <input type="range" id="font-slider" min="14" max="28" value="16" 
                 aria-label="Adjust font size" 
                 aria-valuemin="14" aria-valuemax="28" aria-valuenow="16"
                 oninput="adjustFontSize(this.value)">
          <output id="font-output" for="font-slider">16px</output>
        </div>

        <div class="zoom-control">
          <label>Zoom Level</label>
          <div role="group" aria-label="Zoom controls">
            <button onclick="adjustZoom(-10)" aria-label="Decrease zoom">
              <span aria-hidden="true">−</span> Smaller
            </button>
            <span id="zoom-level" aria-live="polite">100%</span>
            <button onclick="adjustZoom(10)" aria-label="Increase zoom">
              <span aria-hidden="true">+</span> Larger
            </button>
          </div>
        </div>

        <button id="btn-color-blind" onclick="toggleColorBlindMode()" aria-pressed="false" class="control-btn">
          <span aria-hidden="true">🌈</span> Color Blind Friendly
        </button>

        <button id="btn-large-btns" onclick="toggleLargeButtons()" aria-pressed="false" class="control-btn">
          <span aria-hidden="true">🔲</span> Large Interactive Elements
        </button>

        <button id="btn-focus-indicator" onclick="enhanceFocusIndicator()" aria-pressed="false" class="control-btn">
          <span aria-hidden="true">🎯</span> Enhanced Focus Indicator
        </button>
      </fieldset>

      <!-- Audio/Navigation Accessibility -->
      <fieldset class="control-group" aria-labelledby="audio-heading">
        <legend id="audio-heading">Audio & Navigation</legend>
        
        <button id="btn-blind-mode" onclick="toggleBlindMode()" aria-pressed="false" class="control-btn">
          <span aria-hidden="true">🔊</span> Screen Reader Assist
        </button>

        <button id="btn-audio-nav" onclick="toggleAudioNavigation()" aria-pressed="false" class="control-btn">
          <span aria-hidden="true">🧭</span> Audio Navigation
        </button>

        <button id="btn-tts" onclick="speakOutput()" class="control-btn">
          <span aria-hidden="true">📢</span> Read Output Aloud
        </button>

        <div class="speech-rate-control">
          <label for="speech-rate">Speech Rate</label>
          <input type="range" id="speech-rate" min="0.5" max="2" step="0.1" value="1" 
                 aria-label="Adjust speech rate"
                 oninput="updateSpeechRate(this.value)">
          <output id="rate-output" for="speech-rate">1.0x</output>
        </div>

        <button id="btn-voice-input" onclick="startVoiceRecognition()" class="control-btn">
          <span aria-hidden="true">🎤</span> Voice Input (Speech-to-Text)
        </button>

        <button id="btn-continuous-voice" onclick="toggleContinuousVoice()" aria-pressed="false" class="control-btn">
          <span aria-hidden="true">🔁</span> Continuous Voice Mode
        </button>
      </fieldset>

      <!-- Cognitive & Content Accessibility -->
      <fieldset class="control-group" aria-labelledby="cognitive-heading">
        <legend id="cognitive-heading">Content & Cognitive Support</legend>
        
        <button id="btn-simplify" onclick="toggleSimplifyMode()" aria-pressed="false" class="control-btn">
          <span aria-hidden="true">📝</span> Simplified Explanations
        </button>

        <button id="btn-reading-mode" onclick="toggleReadingMode()" aria-pressed="false" class="control-btn">
          <span aria-hidden="true">📖</span> Reading Mode
        </button>

        <button id="btn-step-by-step" onclick="toggleStepByStep()" aria-pressed="false" class="control-btn">
          <span aria-hidden="true">🪜</span> Step-by-Step Mode
        </button>

        <button id="btn-visual-aids" onclick="toggleVisualAids()" aria-pressed="false" class="control-btn">
          <span aria-hidden="true">🖼️</span> Enhanced Visual Aids
        </button>

        <button id="btn-distraction-free" onclick="toggleDistractionFree()" aria-pressed="false" class="control-btn">
          <span aria-hidden="true">🎯</span> Distraction-Free Mode
        </button>
      </fieldset>

      <!-- Motor/Dexterity Accessibility -->
      <fieldset class="control-group" aria-labelledby="motor-heading">
        <legend id="motor-heading">Motor & Dexterity</legend>
        
        <button id="btn-keyboard-only" onclick="enableKeyboardOnlyMode()" aria-pressed="false" class="control-btn">
          <span aria-hidden="true">⌨️</span> Keyboard-Only Mode
        </button>

        <button id="btn-sticky-keys" onclick="toggleStickyKeys()" aria-pressed="false" class="control-btn">
          <span aria-hidden="true">🔑</span> Sticky Keys Helper
        </button>

        <div class="click-delay-control">
          <label for="click-delay">Click Delay Prevention</label>
          <input type="range" id="click-delay" min="0" max="1000" step="100" value="0" 
                 aria-label="Set click delay in milliseconds"
                 oninput="setClickDelay(this.value)">
          <output id="delay-output" for="click-delay">0ms</output>
        </div>

        <button id="btn-hover-assist" onclick="toggleHoverAssist()" aria-pressed="false" class="control-btn">
          <span aria-hidden="true">🖱️</span> Hover Assist
        </button>
      </fieldset>

      <!-- Quick Actions -->
      <div class="quick-actions" role="region" aria-labelledby="quick-heading">
        <h3 id="quick-heading">Quick Actions</h3>
        <button onclick="resetAllSettings()" class="control-btn secondary">
          <span aria-hidden="true">↺</span> Reset All Settings
        </button>
        <button onclick="showKeyboardHelp()" class="control-btn">
          <span aria-hidden="true">❓</span> Keyboard Shortcuts Help
        </button>
        <button onclick="savePreferences()" class="control-btn">
          <span aria-hidden="true">💾</span> Save My Preferences
        </button>
      </div>

      <!-- Glossary with Sign Language Support -->
      <div class="glossary card small" id="glossary" role="region" aria-labelledby="glossary-heading">
        <h3 id="glossary-heading">Programming Glossary</h3>
        <div id="glossary-content">
          <div class="glossary-item">
            <strong>API</strong>
            <p>Application Programming Interface – a way for programs to communicate.</p>
            <button onclick="showSignLanguage('api')" class="icon-btn" aria-label="Show API sign language">
              <span aria-hidden="true">🤟</span>
            </button>
            <button onclick="speakTerm('API', 'Application Programming Interface – a way for programs to communicate')" 
                    class="icon-btn" aria-label="Read API definition aloud">
              <span aria-hidden="true">🔊</span>
            </button>
          </div>
          <div class="glossary-item">
            <strong>Bug</strong>
            <p>An error or defect in code that causes incorrect behavior.</p>
            <button onclick="showSignLanguage('bug')" class="icon-btn" aria-label="Show bug sign language">
              <span aria-hidden="true">🤟</span>
            </button>
            <button onclick="speakTerm('Bug', 'An error or defect in code that causes incorrect behavior')" 
                    class="icon-btn" aria-label="Read bug definition aloud">
              <span aria-hidden="true">🔊</span>
            </button>
          </div>
          <div class="glossary-item">
            <strong>Function</strong>
            <p>A reusable block of code that performs a specific task.</p>
            <button onclick="showSignLanguage('function')" class="icon-btn" aria-label="Show function sign language">
              <span aria-hidden="true">🤟</span>
            </button>
            <button onclick="speakTerm('Function', 'A reusable block of code that performs a specific task')" 
                    class="icon-btn" aria-label="Read function definition aloud">
              <span aria-hidden="true">🔊</span>
            </button>
          </div>
        </div>
        <button onclick="showFullGlossary()" class="control-btn secondary">
          View Full Glossary
        </button>
      </div>

      <!-- Sign Language Video Modal -->
      <div id="sign-modal" class="modal hidden" role="dialog" aria-modal="true" aria-labelledby="sign-modal-title">
        <div class="modal-content">
          <h3 id="sign-modal-title">Sign Language Demonstration</h3>
          <div id="sign-video-container">
            <video id="sign-video" controls aria-label="Sign language demonstration video">
              <source src="" type="video/mp4">
              <track kind="captions" src="" srclang="en" label="English">
              Your browser does not support the video tag.
            </video>
          </div>
          <p id="sign-description"></p>
          <button onclick="closeSignModal()" class="control-btn">Close</button>
        </div>
      </div>

      <!-- Keyboard Shortcuts Reference -->
      <div class="shortcuts card small">
        <h3>Keyboard Shortcuts</h3>
        <ul role="list">
          <li><kbd>Alt+Q</kbd> Focus Question Input</li>
          <li><kbd>Alt+G</kbd> Generate Answer</li>
          <li><kbd>Alt+R</kbd> Read Output Aloud</li>
          <li><kbd>Alt+C</kbd> Toggle High Contrast</li>
          <li><kbd>Alt+V</kbd> Voice Input</li>
          <li><kbd>Alt+H</kbd> Show All Shortcuts</li>
          <li><kbd>Esc</kbd> Cancel/Close</li>
        </ul>
      </div>

    </aside>

    <section class="card main-panel" aria-labelledby="assistant-heading">
      <h2 id="assistant-heading">AI Coding Assistant</h2>

      <!-- Context-aware help -->
      <div id="contextual-help" class="help-banner" role="complementary" aria-live="polite">
        <p>💡 <span id="help-text">Enter your coding question below or choose a template to get started.</span></p>
      </div>

      <label for="question">Your Coding Question</label>
      <textarea id="question" 
                aria-label="Coding question input" 
                aria-describedby="question-help"
                placeholder="Example: Write a Python function to reverse a string"
                rows="4"></textarea>
      <p id="question-help" class="sr-only">Enter your coding question here. You can also use voice input or select a template below.</p>

      <!-- Enhanced Template Section with Categories -->
      <div class="template-section" role="region" aria-labelledby="templates-heading">
        <h3 id="templates-heading">Quick Templates</h3>
        
        <div class="template-category">
          <h4>Explanation Templates</h4>
          <div class="template-row" role="group" aria-label="Explanation templates">
            <button onclick="applyTemplate('Explain this code step by step in simple terms')" 
                    class="template-btn">
              <span aria-hidden="true">📖</span> Explain Code Simply
            </button>
            <button onclick="applyTemplate('What does this code do? Break it down line by line')" 
                    class="template-btn">
              <span aria-hidden="true">🔍</span> Line-by-Line Explanation
            </button>
            <button onclick="applyTemplate('Explain the logic and algorithm used here')" 
                    class="template-btn">
              <span aria-hidden="true">🧠</span> Explain Logic
            </button>
          </div>
        </div>

        <div class="template-category">
          <h4>Debugging Templates</h4>
          <div class="template-row" role="group" aria-label="Debugging templates">
            <button onclick="applyTemplate('Find and fix the bug in this code')" 
                    class="template-btn">
              <span aria-hidden="true">🐛</span> Debug Code
            </button>
            <button onclick="applyTemplate('Why is this code not working? Help me troubleshoot')" 
                    class="template-btn">
              <span aria-hidden="true">🔧</span> Troubleshoot
            </button>
            <button onclick="applyTemplate('Suggest improvements to make this code better')" 
                    class="template-btn">
              <span aria-hidden="true">⚡</span> Improve Code
            </button>
          </div>
        </div>

        <div class="template-category">
          <h4>Learning Templates</h4>
          <div class="template-row" role="group" aria-label="Learning templates">
            <button onclick="applyTemplate('Generate a simple example for beginners')" 
                    class="template-btn">
              <span aria-hidden="true">🌱</span> Beginner Example
            </button>
            <button onclick="applyTemplate('Show me common patterns for this concept')" 
                    class="template-btn">
              <span aria-hidden="true">📚</span> Common Patterns
            </button>
            <button onclick="applyTemplate('Create a practice exercise with solution')" 
                    class="template-btn">
              <span aria-hidden="true">✏️</span> Practice Exercise
            </button>
          </div>
        </div>
      </div>

      <!-- Action Buttons with Clear Labels -->
      <div class="action-row" role="group" aria-label="Main actions">
        <button id="generate-btn" 
                class="primary-btn" 
                onclick="generateAnswer()"
                aria-describedby="generate-help">
          <span aria-hidden="true">✨</span> Generate Answer
        </button>
        <button onclick="clearInput()" aria-label="Clear input field">
          <span aria-hidden="true">🗑️</span> Clear
        </button>
        <button onclick="copyOutput()" aria-label="Copy output to clipboard">
          <span aria-hidden="true">📋</span> Copy Output
        </button>
        <button onclick="speakOutput()" aria-label="Read output aloud">
          <span aria-hidden="true">🔊</span> Read Aloud
        </button>
        <button onclick="downloadOutput()" aria-label="Download output as text file">
          <span aria-hidden="true">💾</span> Download
        </button>
      </div>
      <p id="generate-help" class="sr-only">Click to generate an AI response to your question. You can also press Alt+G.</p>

      <!-- Progress Indicator -->
      <div id="progress-container" class="progress-container hidden" role="status" aria-live="polite">
        <div class="progress-bar">
          <div id="progress-fill" class="progress-fill"></div>
        </div>
        <p id="progress-text">Generating response...</p>
      </div>

      <!-- AI Output with Enhanced Accessibility -->
      <div id="output" 
           class="output" 
           role="region" 
           aria-live="polite" 
           aria-atomic="false"
           aria-label="AI generated response"
           tabindex="0">
        <p class="muted">AI response will appear here. Use Alt+R to read aloud when ready.</p>
      </div>

      <!-- Subtitles/Transcript for Deaf Users -->
      <div id="subtitles" 
           class="subtitles" 
           role="region" 
           aria-label="Response transcript"
           aria-live="off">
        <h3>Transcript</h3>
        <div id="subtitle-content"></div>
      </div>

      <!-- Visual Diagram Area -->
      <div id="visual-diagram" class="visual-diagram hidden" role="img" aria-labelledby="diagram-desc">
        <figure>
          <img id="diagram-img" src="" alt="">
          <figcaption id="diagram-desc"></figcaption>
          <div class="diagram-actions">
            <button onclick="enlargeDiagram()" aria-label="Enlarge diagram">
              <span aria-hidden="true">🔍+</span> Enlarge
            </button>
            <button onclick="readDiagramDescription()" aria-label="Read diagram description">
              <span aria-hidden="true">🔊</span> Describe
            </button>
            <button onclick="downloadDiagram()" aria-label="Download diagram">
              <span aria-hidden="true">💾</span> Download
            </button>
          </div>
        </figure>
      </div>

      <!-- Step-by-Step Breakdown (for cognitive accessibility) -->
      <div id="step-breakdown" class="step-breakdown hidden" role="region" aria-labelledby="steps-heading">
        <h3 id="steps-heading">Step-by-Step Breakdown</h3>
        <ol id="steps-list" class="steps-list"></ol>
      </div>

      <!-- Feedback Section -->
      <div class="feedback-section" role="region" aria-labelledby="feedback-heading">
        <h3 id="feedback-heading">Was this helpful?</h3>
        <div role="group" aria-label="Feedback options">
          <button onclick="submitFeedback('helpful')" class="feedback-btn" aria-label="This was helpful">
            <span aria-hidden="true">👍</span> Helpful
          </button>
          <button onclick="submitFeedback('not-helpful')" class="feedback-btn" aria-label="This was not helpful">
            <span aria-hidden="true">👎</span> Not Helpful
          </button>
          <button onclick="submitFeedback('confusing')" class="feedback-btn" aria-label="This was confusing">
            <span aria-hidden="true">❓</span> Confusing
          </button>
          <button onclick="requestMoreHelp()" class="feedback-btn" aria-label="Request more help">
            <span aria-hidden="true">🙋</span> Need More Help
          </button>
        </div>
      </div>

    </section>
  </main>

  <footer class="container" role="contentinfo">
    <p class="muted">
      Accessible AI Coding Assistant – Designed for inclusive learning. 
      <a href="#" onclick="showAccessibilityStatement(); return false;">Accessibility Statement</a> | 
      <a href="#" onclick="provideFeedback(); return false;">Provide Feedback</a>
    </p>
  </footer>

  <script>
    window.APP_PROFILE = "<?= $profile ?>";
    window.USERNAME = "<?= $username ?>";
  </script>
</body>
</html>