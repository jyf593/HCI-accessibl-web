<?php
// assistant_visual.php - Visual Impairment Support Assistant (Unified Style)
session_start();
if (!isset($_SESSION['username']) || $_SESSION['profile'] !== 'visual') {
    header('Location: profile.php');
    exit;
}
$username = htmlspecialchars($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>AI Coding Assistant - Visual Impairment Support</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="style_visual.css" />
  <script defer src="script.js"></script>
  <script defer src="script_visual.js"></script>
</head>
<body class="visual-mode">
  <!-- Skip Links -->
  <a class="skip-link" href="#assistant-main">Skip to assistant</a>
  <a class="skip-link" href="#output">Skip to output</a>

  <!-- Screen Reader Announcer -->
  <div id="sr-announcer" class="sr-only" role="status" aria-live="polite" aria-atomic="true"></div>

  <!-- Header -->
  <header class="topbar-visual" role="banner">
    <div class="container">
      <h1>🦯 AI Coding Assistant - Visual Support Mode</h1>
      <div class="user-info">
        <span id="username"><?= $username ?></span>
        <span class="profile-badge">Visual Support</span>
        <form style="display:inline" method="post" action="index.php">
          <button class="link-btn" aria-label="Logout from assistant">Logout</button>
        </form>
      </div>
    </div>
  </header>

  <!-- Main Content -->
  <main id="assistant-main" class="container-wide" role="main">
    
    <!-- Sidebar: Controls -->
    <aside class="sidebar card" aria-labelledby="sidebar-heading" role="complementary">
      <h2 id="sidebar-heading">🔊 Accessibility Controls</h2>

      <!-- Voice Controls -->
      <fieldset class="control-group">
        <legend>Voice Controls</legend>
        
        <button id="btn-voice-input" onclick="startVoiceInput()" aria-pressed="false" class="control-btn">
          <span aria-hidden="true">🎤</span> Voice Input
        </button>

        <button id="btn-speak-output" onclick="speakOutput()" class="control-btn">
          <span aria-hidden="true">🔊</span> Read Output
        </button>

        <button id="btn-stop-speech" onclick="stopSpeaking()" class="control-btn">
          <span aria-hidden="true">⏹️</span> Stop Reading
        </button>

        <div class="rate-control">
          <label for="speech-rate">Speech Rate</label>
          <div class="rate-buttons">
            <button onclick="setSpeechRate(0.7)" class="btn-rate">Slow</button>
            <button onclick="setSpeechRate(1.0)" class="btn-rate active">Normal</button>
            <button onclick="setSpeechRate(1.5)" class="btn-rate">Fast</button>
          </div>
        </div>
      </fieldset>

      <!-- Visual Controls -->
      <fieldset class="control-group">
        <legend>Visual Settings</legend>
        
        <label>Text Size</label>
        <div class="size-buttons">
          <button onclick="changeTextSize('normal')" class="btn-size">Normal</button>
          <button onclick="changeTextSize('large')" class="btn-size active">Large</button>
          <button onclick="changeTextSize('xlarge')" class="btn-size">X-Large</button>
        </div>

        <button id="btn-color-scheme" onclick="toggleColorScheme()" class="control-btn" style="margin-top: 1rem;">
          <span aria-hidden="true">🎨</span> <span id="color-scheme-text">Yellow on Black</span>
        </button>
      </fieldset>

      <!-- Keyboard Shortcuts -->
      <div class="shortcuts-card">
        <h3>⌨️ Keyboard Shortcuts</h3>
        <div class="shortcut-item">
          <kbd>Alt+Q</kbd> <span>Focus Question</span>
        </div>
        <div class="shortcut-item">
          <kbd>Alt+G</kbd> <span>Generate Answer</span>
        </div>
        <div class="shortcut-item">
          <kbd>Alt+R</kbd> <span>Read Answer</span>
        </div>
        <div class="shortcut-item">
          <kbd>Alt+V</kbd> <span>Voice Input</span>
        </div>
        <div class="shortcut-item">
          <kbd>Esc</kbd> <span>Stop Reading</span>
        </div>
      </div>
    </aside>

    <!-- Main Panel -->
    <section class="card main-panel" aria-labelledby="assistant-heading" >
      <h2 id="assistant-heading">AI Coding Assistant</h2>

      <div id="contextual-help" class="help-banner" role="complementary" aria-live="polite">
        <p>💡 <span id="help-text">Use voice input or type your coding question. All responses are optimized for screen readers.</span></p>
      </div>

      <label for="question">Your Coding Question</label>
      <textarea id="question" 
                aria-label="Coding question input" 
                placeholder="Example: How do I reverse a string in Python?"
                rows="4"></textarea>

      <!-- Voice Status Indicator -->
      <div id="voice-status" class="voice-status hidden" role="status" aria-live="polite">
        <span class="pulse-icon">🎤</span>
        <span>Listening...</span>
      </div>

      <!-- Template Section -->
      <div class="template-section">
        <h3>🌟 Quick Templates</h3>
        
        <div class="template-category">
    
          <div class="template-row">
            <button onclick="applyTemplate('Explain this step by step in simple terms')" class="template-btn">
              📖 Simple Explanation
            </button>
            <button onclick="applyTemplate('Show me a real-world example')" class="template-btn">
              🌎 Real Example
            </button>
            <button onclick="applyTemplate('Find and fix errors in my code')" class="template-btn">
              🐛 Debug Code
            </button>
            <button onclick="applyTemplate('Explain what this code does')" class="template-btn">
              🔍 Explain Code
            </button>
          </div>
        </div>
      </div>

      <!-- Action Buttons -->
      <div class="action-row">
        <button id="generate-btn" class="primary-btn" onclick="generateAnswer()">
          ✨ Generate Answer
        </button>
        <button onclick="clearInput()">🗑️ Clear</button>
        <button onclick="speakQuestion()">🔊 Read Question</button>
        <button onclick="copyOutput()">📋 Copy</button>
        <button onclick="downloadOutput()">💾 Save</button>
      </div>

      <!-- Progress Indicator -->
      <div id="progress-container" class="progress-container hidden" role="status" aria-live="polite">
        <div class="progress-bar">
          <div id="progress-fill" class="progress-fill"></div>
        </div>
        <p id="progress-text">⏳ Generating your answer...</p>
      </div>

      <!-- Output Area -->
      <div id="output" 
           class="output" 
           role="region" 
           aria-live="polite" 
           aria-label="AI generated response"
           tabindex="0">
        <p class="muted">Your answer will appear here. Press Alt+R to have it read aloud.</p>
      </div>

      <!-- Step Breakdown (always visible) -->
      <div id="step-breakdown" class="step-breakdown" role="region" aria-labelledby="steps-heading">
        <h3 id="steps-heading">📝 Step-by-Step Guide</h3>
        <ol id="steps-list" class="steps-list">
          <li class="muted">Steps will appear here after generating an answer.</li>
        </ol>
      </div>

      <!-- Feedback Section -->
      <div class="feedback-section">
        <h3>How was this answer?</h3>
        <div role="group" aria-label="Feedback options">
          <button onclick="submitFeedback('helpful')" class="feedback-btn">😊 Helpful</button>
          <button onclick="submitFeedback('confusing')" class="feedback-btn">😕 Confusing</button>
          <button onclick="submitFeedback('need-help')" class="feedback-btn">🙋 Need More Help</button>
        </div>
      </div>
    </section>
  </main>

  <script>
    window.APP_PROFILE = "visual";
    window.USERNAME = "<?= $username ?>";
  </script>
</body>
</html>