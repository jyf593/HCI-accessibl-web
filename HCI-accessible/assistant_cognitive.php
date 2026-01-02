<?php
// assistant_cognitive.php - Cognitive Support / Beginner Specialized Assistant
session_start();
if (!isset($_SESSION['username']) || $_SESSION['profile'] !== 'cognitive') {
    header('Location: profile.php');
    exit;
}
$username = htmlspecialchars($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>AI Coding Assistant - Beginner Friendly Mode</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="style_cognitive.css" />
  <script defer src="script.js"></script>
  <script defer src="script_cognitive.js"></script>
  <script defer src="accordion-helper.js"></script>
</head>
<body class="cognitive-mode">
  <a class="skip-link" href="#assistant-main">Skip to assistant</a>
  <a class="skip-link" href="#output">Skip to output</a>

  <div id="sr-announcer" class="sr-only" role="status" aria-live="polite" aria-atomic="true"></div>

  <header class="topbar" role="banner">
    <div class="container">
      <h1>🧠 AI Coding Assistant - Beginner Friendly Mode</h1>
      <div class="user-info">
        <span id="username"><?= $username ?></span>
        <span class="profile-badge">Beginner Friendly</span>
        <form style="display:inline" method="post" action="index.php">
          <button class="link-btn" aria-label="Logout from assistant">Logout</button>
        </form>
      </div>
    </div>
  </header>

  <main id="assistant-main" class="container-wide" role="main">
    <aside class="sidebar card" aria-labelledby="sidebar-heading" role="complementary">
      <h2 id="sidebar-heading">Learning Support</h2>

      <fieldset class="control-group">
        <legend>Content Simplification</legend>
        
        <button id="btn-simplify" onclick="toggleSimplifyMode()" aria-pressed="true" class="control-btn active">
          <span aria-hidden="true">📖</span> Simplified Language
        </button>

        <button id="btn-step-by-step" onclick="toggleStepByStep()" aria-pressed="true" class="control-btn active">
          <span aria-hidden="true">🪜</span> Step-by-Step Mode
        </button>

        <button id="btn-visual-aids" onclick="toggleVisualAids()" aria-pressed="true" class="control-btn active">
          <span aria-hidden="true">🖼️</span> Visual Aids
        </button>
      </fieldset>

      <fieldset class="control-group">
        <legend>Focus & Clarity</legend>
        
        <button id="btn-reading-mode" onclick="toggleReadingMode()" aria-pressed="false" class="control-btn">
          <span aria-hidden="true">📄</span> Reading Mode
        </button>

        <button id="btn-distraction-free" onclick="toggleDistractionFree()" aria-pressed="false" class="control-btn">
          <span aria-hidden="true">🎯</span> Distraction-Free
        </button>
      </fieldset>

      <div class="glossary card small">
        <h3>Programming Terms</h3>
        <div class="glossary-item">
          <strong>Function</strong>
          <p>A reusable block of code</p>
        </div>
        <div class="glossary-item">
          <strong>Variable</strong>
          <p>A storage box for data</p>
        </div>
        <div class="glossary-item">
          <strong>Loop</strong>
          <p>Code that repeats</p>
        </div>
        <button onclick="showFullGlossary()" class="control-btn secondary">
          View Full Glossary
        </button>
      </div>
    </aside>

    <section class="card main-panel" aria-labelledby="assistant-heading">
      <h2 id="assistant-heading">AI Coding Assistant</h2>

      <div id="contextual-help" class="help-banner" role="complementary" aria-live="polite">
        <p>💡 <span id="help-text">Choose a template below or type your own question in simple language.</span></p>
      </div>

      <label for="question">Your Coding Question (Use Simple Language)</label>
      <textarea id="question" 
                aria-label="Coding question input" 
                placeholder="Example: How do I make text appear backwards in Python?"
                rows="4"></textarea>

      <div class="template-section">
        <h3>🌟 Beginner Templates</h3>
        
        <div class="template-category">

          <div class="template-row">
            <button onclick="applyTemplate('Explain this like I am 5 years old')" class="template-btn">
              🍼 Super Simple Explanation
            </button>
            <button onclick="applyTemplate('Show me a real-world example')" class="template-btn">
              🌎 Real World Example
            </button>

            <button onclick="applyTemplate('Create a practice exercise for beginners')" class="template-btn">
              ✏️ Practice Exercise
            </button>
            <button onclick="applyTemplate('Give me step-by-step instructions')" class="template-btn">
              🪜 Step by Step
            </button>
          </div>
        </div>
      </div>

      <div class="action-row">
        <button id="generate-btn" class="primary-btn" onclick="generateAnswer()">
          ✨ Get Answer
        </button>
        <button onclick="clearInput()">🗑️ Clear</button>
        <button onclick="copyOutput()">📋 Copy</button>
        <button onclick="downloadOutput()">💾 Save</button>
      </div>

      <div id="progress-container" class="progress-container hidden" role="status" aria-live="polite">
        <div class="progress-bar">
          <div id="progress-fill" class="progress-fill"></div>
        </div>
        <p id="progress-text">⏳ Creating your answer...</p>
      </div>

      <div id="output" 
           class="output" 
           role="region" 
           aria-live="polite" 
           aria-label="AI generated response"
           tabindex="0">
        <p class="muted">Your answer will appear here in simple, easy-to-understand language.</p>
      </div>

      <div id="step-breakdown" class="step-breakdown" role="region" aria-labelledby="steps-heading">
        <h3 id="steps-heading">📝 Step-by-Step Guide</h3>
        <ol id="steps-list" class="steps-list">
          <li class="muted">Steps will appear here after generating an answer.</li>
        </ol>
      </div>

      <div class="feedback-section">
        <h3>How was this explanation?</h3>
        <div role="group" aria-label="Feedback options">
          <button onclick="submitFeedback('easy')" class="feedback-btn">😊 Easy to Understand</button>
          <button onclick="submitFeedback('confusing')" class="feedback-btn">😕 Still Confusing</button>
          <button onclick="submitFeedback('need-help')" class="feedback-btn">🙋 Need More Help</button>
        </div>
      </div>
    </section>
  </main>

  <script>
    window.APP_PROFILE = "cognitive";
    window.USERNAME = "<?= $username ?>";
  </script>
</body>
</html>