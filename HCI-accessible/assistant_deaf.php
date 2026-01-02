<?php
// assistant_deaf.php - Deaf/Hard of Hearing Specialized Assistant
session_start();
if (!isset($_SESSION['username']) || $_SESSION['profile'] !== 'deaf') {
    header('Location: profile.php');
    exit;
}
$username = htmlspecialchars($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>AI Coding Assistant - Deaf/HoH Mode</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="style_deaf.css" />
  <script defer src="script.js"></script>
  <script defer src="script_deaf.js"></script>
</head>
<body class="deaf-mode">
  <a class="skip-link" href="#assistant-main">Skip to assistant</a>
  <a class="skip-link" href="#output">Skip to output</a>

  <div id="sr-announcer" class="sr-only" role="status" aria-live="polite" aria-atomic="true"></div>

  <!-- Visual notification area -->
  <div id="visual-notifications" class="visual-notification hidden" role="alert" aria-live="assertive">
    <span id="notification-icon">ℹ️</span>
    <span id="notification-text"></span>
  </div>

  <header class="topbar" role="banner">
    <div class="container">
      <h1>👂 AI Coding Assistant - Deaf/HoH Mode</h1>
      <div class="user-info">
        <span id="username"><?= $username ?></span>
        <span class="profile-badge">Deaf/HoH</span>
        <form style="display:inline" method="post" action="index.php">
          <button class="link-btn" aria-label="Logout from assistant">Logout</button>
        </form>
      </div>
    </div>
  </header>

  <main id="assistant-main" class="container-wide" role="main">
    <aside class="sidebar card" aria-labelledby="sidebar-heading" role="complementary">
      <h2 id="sidebar-heading">Visual Communication</h2>

      <fieldset class="control-group">
        <legend>Visual Feedback</legend>
        
        <button id="btn-captions" onclick="toggleCaptions()" aria-pressed="true" class="control-btn active">
          <span aria-hidden="true">📝</span> Live Captions
        </button>

        <button id="btn-visual-alerts" onclick="toggleVisualAlerts()" aria-pressed="true" class="control-btn active">
          <span aria-hidden="true">🔔</span> Visual Notifications
        </button>

        <button id="btn-flash-alerts" onclick="toggleFlashAlerts()" aria-pressed="false" class="control-btn">
          <span aria-hidden="true">💡</span> Flash Alerts
        </button>
      </fieldset>

      <fieldset class="control-group">
        <legend>Sign Language Support</legend>
        
        <button onclick="showGlossary()" class="control-btn">
          <span aria-hidden="true">🤟</span> Programming Glossary
        </button>

        <!-- <button onclick="showSignLanguageVideo('api')" class="control-btn">
          <span aria-hidden="true">🎥</span> Sign Language Videos
        </button> -->
      </fieldset>

      <div class="glossary card small">
        <h3>Quick Terms</h3>
        <div class="glossary-item">
          <strong>API</strong>
          <p>Application Programming Interface</p>
          <button onclick="showSignLanguageVideo('api')" class="icon-btn" aria-label="Show API sign language">
            🤟
          </button>
        </div>
        <div class="glossary-item">
          <strong>Bug</strong>
          <p>Error in code</p>
          <button onclick="showSignLanguageVideo('bug')" class="icon-btn" aria-label="Show bug sign language">
            🤟
          </button>
        </div>
      </div>
    </aside>

    <section class="card main-panel" aria-labelledby="assistant-heading">
      <h2 id="assistant-heading">AI Coding Assistant</h2>

      <div id="contextual-help" class="help-banner" role="complementary">
        <p>💡 <span id="help-text">All responses include automatic transcripts below.</span></p>
      </div>

      <label for="question">Your Coding Question</label>
      <textarea id="question" 
                aria-label="Coding question input" 
                placeholder="Example: Write a Python function to reverse a string"
                rows="4"></textarea>

      <div class="template-section">
        <h3>Quick Templates</h3>
        <div class="template-row">
          <button onclick="applyTemplate('Explain this code visually with diagrams')" class="template-btn">
            🖼️ Visual Explanation
          </button>
          <button onclick="applyTemplate('Show me a flowchart of this algorithm')" class="template-btn">
            📊 Flowchart
          </button>
          <button onclick="applyTemplate('Create a simple visual example')" class="template-btn">
            🎨 Visual Example
          </button>
        </div>
      </div>

      <div class="action-row">
        <button id="generate-btn" class="primary-btn" onclick="generateAnswer()">
          ✨ Generate Answer
        </button>
        <button onclick="clearInput()">🗑️ Clear</button>
        <button onclick="copyOutput()">📋 Copy</button>
        <button onclick="downloadOutput()">💾 Download</button>
      </div>

      <div id="progress-container" class="progress-container hidden" role="status">
        <div class="progress-bar">
          <div id="progress-fill" class="progress-fill"></div>
        </div>
        <p id="progress-text">⏳ Generating response...</p>
      </div>

      <div id="output" 
           class="output" 
           role="region" 
           aria-label="AI generated response"
           tabindex="0">
        <p class="muted">AI response will appear here with full transcript.</p>
      </div>

      <!-- Always visible transcript for deaf users -->
      <div id="subtitles" class="subtitles" role="region" aria-label="Response transcript">
        <h3>📝 Full Transcript</h3>
        <div id="subtitle-content">
          <p class="muted">Transcript will appear here automatically.</p>
        </div>
      </div>

      <div class="feedback-section">
        <h3>Was this helpful?</h3>
        <div role="group" aria-label="Feedback options">
          <button onclick="submitFeedback('helpful')" class="feedback-btn">👍 Helpful</button>
          <button onclick="submitFeedback('not-helpful')" class="feedback-btn">👎 Not Helpful</button>
          <button onclick="submitFeedback('needs-visuals')" class="feedback-btn">🖼️ Need More Visuals</button>
        </div>
      </div>
    </section>
  </main>

  <script>
    window.APP_PROFILE = "deaf";
    window.USERNAME = "<?= $username ?>";
  </script>
</body>
</html>