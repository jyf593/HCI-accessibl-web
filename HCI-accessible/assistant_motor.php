<?php
// assistant_motor.php - Motor Impairment Specialized Assistant
session_start();
if (!isset($_SESSION['username']) || $_SESSION['profile'] !== 'motor') {
    header('Location: profile.php');
    exit;
}
$username = htmlspecialchars($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>AI Coding Assistant - Motor Accessibility Mode</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="style_motor.css" />
  <script defer src="script.js"></script>
  <script defer src="script_motor.js"></script>
  
  <!-- MediaPipe Hand Tracking -->
  <script src="https://cdn.jsdelivr.net/npm/@mediapipe/camera_utils/camera_utils.js" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/@mediapipe/control_utils/control_utils.js" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/@mediapipe/drawing_utils/drawing_utils.js" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/@mediapipe/hands/hands.js" crossorigin="anonymous"></script>
  
  <style>
    /* Camera Overlay Styles */
    .camera-overlay {
      position: fixed;
      top: 20px;
      right: 20px;
      width: 320px;
      height: 270px; /* Increased for header */
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.5);
      z-index: 9999;
      border: 3px solid #333;
      display: none;
      cursor: move;
    }
    
    .camera-overlay.enabled {
      display: flex;
      flex-direction: column;
    }
    
    .camera-overlay.active { border-color: #4CAF50; } 
    .camera-overlay.pending { border-color: #FFC107; }
    
    .camera-overlay.dragging {
      opacity: 0.8;
      cursor: grabbing;
    }

    .camera-header {
      background: #333;
      color: white;
      padding: 8px 12px;
      font-size: 0.9rem;
      font-weight: bold;
      display: flex;
      justify-content: space-between;
      align-items: center;
      cursor: grab;
      border-radius: 9px 9px 0 0;
      user-select: none;
    }

    .camera-header:active {
      cursor: grabbing;
    }

    .camera-close-btn {
      background: none;
      border: none;
      color: white;
      font-size: 1.2rem;
      cursor: pointer;
      padding: 0 5px;
      line-height: 1;
      opacity: 0.7;
      transition: opacity 0.2s;
    }

    .camera-close-btn:hover {
      opacity: 1;
    }

    .camera-video-container {
      flex: 1;
      background: #000;
      position: relative;
      overflow: hidden;
      border-radius: 0 0 9px 9px;
    }

    .input_video { display: none; }
    .output_canvas { 
      width: 100%; 
      height: 100%; 
      transform: scaleX(-1); 
    }
    
    /* Gesture Feedback Box */
    .gesture-feedback-box {
      position: fixed;
      bottom: 20px;
      left: 50%;
      transform: translateX(-50%);
      padding: 15px 30px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.15);
      font-size: 1.1rem;
      font-weight: bold;
      display: none;
      flex-direction: column;
      align-items: center;
      z-index: 9998;
      cursor: move;
      user-select: none;
    }

    .gesture-feedback-box.enabled {
      display: flex;
    }

    .gesture-feedback-box.dragging {
      opacity: 0.8;
      cursor: grabbing;
    }

    .feedback-content {
      display: flex;
      align-items: center;
      width: 100%;
    }

    /* Progress Bar for Dwell Click */
    .gesture-progress-bar {
      height: 5px;
      width: 150px;
      margin-left: 15px;
      background-color: #eee;
      border-radius: 2px;
      overflow: hidden;
    }
    
    .gesture-progress-fill {
      height: 100%;
      width: 0%;
      background-color: #4CAF50;
      transition: width 0.1s linear;
    }
    
    /* Gesture Guide Card */
    .gesture-guide {
      margin-top: 15px;
      padding: 15px;
      border: 1px solid #ccc;
      border-radius: 8px;
      background-color: #f9f9f9;
    }

    .gesture-guide h4 {
      margin-top: 0;
      color: #666;
      font-size: 1em;
    }

    .gesture-guide ul {
      list-style-type: none;
      padding: 0;
      font-size: 0.9em;
      margin: 10px 0 0 0;
    }

    .gesture-guide li {
      padding: 5px 0;
    }

    /* Toggle button for gesture control */
    .gesture-toggle-indicator {
      display: inline-block;
      width: 10px;
      height: 10px;
      border-radius: 50%;
      background-color: #ccc;
      margin-left: 8px;
    }

    .gesture-toggle-indicator.active {
      background-color: #4CAF50;
    }
  </style>
</head>
<body class="motor-mode">
  <a class="skip-link" href="#assistant-main">Skip to assistant</a>
  <a class="skip-link" href="#output">Skip to output</a>

  <div id="sr-announcer" class="sr-only" role="status" aria-live="polite" aria-atomic="true"></div>

  <header class="topbar" role="banner">
    <div class="container">
      <h1>⌨️ AI Coding Assistant - Motor Accessibility Mode</h1>
      <div class="user-info">
        <span id="username"><?= $username ?></span>
        <span class="profile-badge">Motor Accessibility</span>
        <form style="display:inline" method="post" action="index.php">
          <button class="link-btn" aria-label="Logout from assistant">Logout</button>
        </form>
      </div>
    </div>
  </header>

  <main id="assistant-main" class="container-wide" role="main">
    <aside class="sidebar card" aria-labelledby="sidebar-heading" role="complementary">
      <h2 id="sidebar-heading">Motor Controls</h2>

      <fieldset class="control-group">
        <legend>Input Methods</legend>
        
        <button id="btn-voice-input" onclick="startVoiceRecognition()" class="control-btn">
          <span aria-hidden="true">🎤</span> Voice Input
        </button>

        <button id="btn-continuous-voice" onclick="toggleContinuousVoice()" aria-pressed="false" class="control-btn">
          <span aria-hidden="true">🔴</span> Continuous Voice
        </button>

        <button id="btn-gesture-control" onclick="toggleGestureControl()" aria-pressed="false" class="control-btn">
          <span aria-hidden="true">👋</span> Gesture Control
          <span class="gesture-toggle-indicator" id="gesture-indicator"></span>
        </button>

        <button id="btn-sticky-keys" onclick="toggleStickyKeys()" aria-pressed="true" class="control-btn active">
          <span aria-hidden="true">🔒</span> Sticky Keys Helper
        </button>
      </fieldset>

      <fieldset class="control-group">
        <legend>Interaction Settings</legend>
        
        <div class="click-delay-control">
          <label for="click-delay">Click Delay Prevention</label>
          <input type="range" id="click-delay" min="0" max="1000" step="100" value="300" 
                 aria-label="Set click delay in milliseconds"
                 oninput="setClickDelay(this.value)">
          <output id="delay-output" for="click-delay">300ms</output>
        </div>

        <button id="btn-hover-assist" onclick="toggleHoverAssist()" aria-pressed="true" class="control-btn active">
          <span aria-hidden="true">🖱️</span> Hover Assist
        </button>
      </fieldset>

      <div class="gesture-guide card small" id="gesture-guide" style="display: none;">
        <h3>🎙️ Gesture Voice Control</h3>
        <h4 id="dictation-state">Status: Disabled</h4>
        <p style="font-size: 0.9em;">Operations:</p>
        <ul>
          <li>✊ Fist (hold 1s): Start dictation</li>
          <li>🖐️ Open hand (hold 1s): Stop dictation</li>
        </ul>
      </div>

      <div class="quick-actions">
        <h3>Quick Actions</h3>
        <button onclick="showKeyboardHelp()" class="control-btn">
          <span aria-hidden="true">❓</span> Keyboard Shortcuts
        </button>
      </div>

      <div class="shortcuts card small">
        <h3>Keyboard Shortcuts</h3>
        <ul role="list">
          <li><kbd>Alt+Q</kbd> Focus Question</li>
          <li><kbd>Alt+G</kbd> Generate Answer</li>
          <li><kbd>Alt+V</kbd> Voice Input</li>
          <li><kbd>Alt+H</kbd> Toggle Gesture Control</li>
          <li><kbd>Tab</kbd> Next Element</li>
          <li><kbd>Shift+Tab</kbd> Previous Element</li>
        </ul>
      </div>
    </aside>

    <section class="card main-panel" aria-labelledby="assistant-heading">
      <h2 id="assistant-heading">AI Coding Assistant</h2>

      <div id="contextual-help" class="help-banner" role="complementary" aria-live="polite">
        <p>💡 <span id="help-text">Use voice input, gesture control, or keyboard shortcuts for easy navigation.</span></p>
      </div>

      <label for="question">Your Coding Question</label>
      <textarea id="question" 
                aria-label="Coding question input" 
                placeholder="Example: Write a Python function to reverse a string"
                rows="4"></textarea>

      <div class="template-section">
        <h3>Quick Templates</h3>
        <div class="template-row">
          <button onclick="applyTemplate('Explain this code step by step in simple terms')" class="template-btn">
            <span class="btn-number">1</span> Explain Code
          </button>
          <button onclick="applyTemplate('Find and fix the bug in this code')" class="template-btn">
            <span class="btn-number">2</span> Debug Code
          </button>
          <button onclick="applyTemplate('Generate a simple example for beginners')" class="template-btn">
            <span class="btn-number">3</span> Beginner Example
          </button>
        </div>
      </div>

      <div class="action-row">
        <button id="generate-btn" class="primary-btn" onclick="generateAnswer()">
          <span class="btn-number">G</span> Generate Answer
        </button>
        <button onclick="clearInput()">
          <span class="btn-number">C</span> Clear
        </button>
        <button onclick="copyOutput()">
          <span class="btn-number">P</span> Copy
        </button>
      </div>

      <div id="progress-container" class="progress-container hidden" role="status" aria-live="polite">
        <div class="progress-bar">
          <div id="progress-fill" class="progress-fill"></div>
        </div>
        <p id="progress-text">Generating response...</p>
      </div>

      <div id="output" 
           class="output" 
           role="region" 
           aria-live="polite" 
           aria-label="AI generated response"
           tabindex="0">
        <p class="muted">AI response will appear here.</p>
      </div>

      <div class="feedback-section">
        <h3>Was this helpful?</h3>
        <div role="group" aria-label="Feedback options">
          <button onclick="submitFeedback('helpful')" class="feedback-btn">
            <span class="btn-number">1</span> 👍 Helpful
          </button>
          <button onclick="submitFeedback('not-helpful')" class="feedback-btn">
            <span class="btn-number">2</span> 👎 Not Helpful
          </button>
        </div>
      </div>
    </section>
  </main>

  <!-- Gesture Control Elements (Hidden by default) -->
  <div class="camera-overlay" id="camera-box">
    <div class="camera-header" id="camera-drag-handle">
      <span>📹 Gesture Camera</span>
      <button class="camera-close-btn" onclick="toggleGestureControl()" aria-label="Close camera">×</button>
    </div>
    <div class="camera-video-container">
      <video class="input_video"></video>
      <canvas class="output_canvas" width="320" height="240"></canvas>
    </div>
  </div>

  <div class="gesture-feedback-box" id="gesture-feedback">
    <div class="feedback-content">
      <span id="gesture-status-text">Initializing gesture control...</span>
      <div class="gesture-progress-bar">
        <div class="gesture-progress-fill" id="gesture-progress-fill"></div>
      </div>
    </div>
  </div>

  <script>
    window.APP_PROFILE = "motor";
    window.USERNAME = "<?= $username ?>";
  </script>
  
  <script>
    // ========================================
    // GESTURE CONTROL SYSTEM
    // ========================================
    
    const videoElement = document.getElementsByClassName('input_video')[0];
    const canvasElement = document.getElementsByClassName('output_canvas')[0];
    const canvasCtx = canvasElement.getContext('2d'); 
    
    const gestureStatusText = document.getElementById('gesture-status-text');
    const gestureProgressFill = document.getElementById('gesture-progress-fill');
    const dictationState = document.getElementById('dictation-state'); 
    const cameraBox = document.getElementById('camera-box'); 
    const gestureFeedback = document.getElementById('gesture-feedback');
    const gestureGuide = document.getElementById('gesture-guide');
    const gestureIndicator = document.getElementById('gesture-indicator');
    const questionTextarea = document.getElementById('question');

    // Core State
    const TRIGGER_DELAY = 1000; // 1 second dwell time
    let gestureControlEnabled = false;
    let isDictationActive = false;
    let gestureTimer = null;
    let currentGesture = 'NONE';
    let lastUpdateTime = performance.now();
    let gestureHeldDuration = 0;

    // Web Speech API
    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
    let recognition = null;
    let isRecognizing = false;

    if (SpeechRecognition) {
      recognition = new SpeechRecognition();
      recognition.lang = 'en-US';
      recognition.interimResults = true;
      recognition.continuous = true;

      recognition.onresult = (event) => {
        let final_transcript = '';
        let interim_transcript = '';

        for (let i = event.resultIndex; i < event.results.length; ++i) {
          if (event.results[i].isFinal) {
            final_transcript += event.results[i][0].transcript;
          } else {
            interim_transcript += event.results[i][0].transcript;
          }
        }
        
        questionTextarea.value = final_transcript + interim_transcript;
        questionTextarea.scrollTop = questionTextarea.scrollHeight;
      };

      recognition.onerror = (event) => {
        console.error('Recognition Error:', event.error);
        if (isRecognizing) {
          isRecognizing = false;
          isDictationActive = false;
          updateDictationStatus('❌ Dictation failed - Restart with fist gesture', 'red');
          gestureStatusText.innerText = 'Voice recognition failed. Use fist gesture to restart.';
        }
      };
      
      recognition.onend = () => {
        if (isRecognizing) {
          setTimeout(() => {
            try {
              recognition.start();
            } catch (e) {
              console.warn("Restarting recognition failed:", e);
            }
          }, 100); 
        }
      };
    }

    // ========================================
    // GESTURE DETECTION ALGORITHM
    // ========================================
    
    function detectGesture(landmarks) {
      const isFingerCurled = (tip_idx, base_idx) => {
        return landmarks[tip_idx].y > landmarks[base_idx].y; 
      };
      
      const areFourFingersCurled = (
        isFingerCurled(8, 5) && 
        isFingerCurled(12, 9) && 
        isFingerCurled(16, 13) && 
        isFingerCurled(20, 17)
      );

      const areFiveFingersExtended = (
        landmarks[4].y < landmarks[2].y &&
        !isFingerCurled(8, 5) && 
        !isFingerCurled(12, 9) && 
        !isFingerCurled(16, 13) && 
        !isFingerCurled(20, 17)
      );

      // Fist: Four fingers curled + thumb curled
      if (areFourFingersCurled && landmarks[4].y > landmarks[5].y) {
        return 'FIST';
      }
      
      // Open Palm: All fingers extended
      if (areFiveFingersExtended) {
        return 'OPEN_PALM';
      }
      
      return 'NONE';
    }
    
    // ========================================
    // MEDIAPIPE PROCESSING LOOP
    // ========================================
    
    function onResults(results) {
      if (!gestureControlEnabled) return;
      
      canvasCtx.save();
      canvasCtx.clearRect(0, 0, canvasElement.width, canvasElement.height);
      
      if (results.image) {
        canvasCtx.drawImage(results.image, 0, 0, canvasElement.width, canvasElement.height);
      }

      const now = performance.now();
      const deltaTime = now - lastUpdateTime;
      lastUpdateTime = now;
      
      let detected = 'NONE';
      
      if (results.multiHandLandmarks && results.multiHandLandmarks.length > 0) {
        const landmarks = results.multiHandLandmarks[0];
        drawConnectors(canvasCtx, landmarks, HAND_CONNECTIONS, {color: '#00FF00', lineWidth: 2});
        drawLandmarks(canvasCtx, landmarks, {color: '#FF0000', lineWidth: 1});
        
        detected = detectGesture(landmarks);
      }
      
      // Dwell Click Logic
      let requiredGesture = 'NONE';

      if (!isDictationActive && detected === 'FIST') {
        requiredGesture = 'FIST';
      } else if (isDictationActive && detected === 'OPEN_PALM') {
        requiredGesture = 'OPEN_PALM';
      }
      
      cameraBox.classList.remove('active', 'pending');

      if (requiredGesture !== currentGesture) {
        clearTimeout(gestureTimer);
        gestureHeldDuration = 0;
        currentGesture = requiredGesture;
      }

      if (currentGesture !== 'NONE') {
        gestureHeldDuration += deltaTime;
        
        let progress = Math.min(100, (gestureHeldDuration / TRIGGER_DELAY) * 100);
        gestureProgressFill.style.width = `${progress}%`;
        cameraBox.classList.add('pending');
        
        if (gestureHeldDuration >= TRIGGER_DELAY) {
          executeGestureCommand(currentGesture);
          gestureHeldDuration = 0; 
          currentGesture = 'NONE'; 
        } else {
          gestureStatusText.innerText = `Hold: ${getGestureName(currentGesture)}... (${Math.floor(progress)}%)`;
        }
      } else {
        gestureProgressFill.style.width = '0%';
        if (isDictationActive) {
          gestureStatusText.innerText = '🎙️ Dictating... Hold open hand to stop';
          cameraBox.classList.add('active');
        } else {
          gestureStatusText.innerText = 'Waiting for gesture (make fist to start)...';
        }
      }
      
      canvasCtx.restore();
    }
    
    // ========================================
    // GESTURE COMMAND EXECUTION
    // ========================================
    
    function executeGestureCommand(cmd) {
      if (cmd === 'FIST' && recognition) {
        if (!isRecognizing) {
          try {
            recognition.start();
            isRecognizing = true;
            isDictationActive = true;
            updateDictationStatus('🎙️ Dictation active', 'green');
            questionTextarea.focus();
          } catch (e) {
            console.warn("Recognition start attempted while running.", e);
          }
        }
      } else if (cmd === 'OPEN_PALM' && recognition) {
        if (isRecognizing) {
          recognition.stop();
          isRecognizing = false;
          isDictationActive = false;
          updateDictationStatus('Status: Stopped (Ready)', '#666');
        }
      }
      
      // Visual feedback
      gestureProgressFill.style.backgroundColor = '#00BCD4'; 
      setTimeout(() => {
        gestureProgressFill.style.backgroundColor = '#4CAF50';
      }, 500);
    }

    function getGestureName(cmd) {
      if (cmd === 'FIST') return 'Fist (Start)';
      if (cmd === 'OPEN_PALM') return 'Open Hand (Stop)';
      return 'Unknown';
    }

    function updateDictationStatus(text, color) {
      dictationState.innerText = text;
      dictationState.style.color = color;
    }

    // ========================================
    // TOGGLE GESTURE CONTROL
    // ========================================
    
    let hands = null;
    let camera = null;

    function toggleGestureControl() {
      gestureControlEnabled = !gestureControlEnabled;
      const btn = document.getElementById('btn-gesture-control');
      
      if (gestureControlEnabled) {
        btn.classList.add('active');
        btn.setAttribute('aria-pressed', 'true');
        gestureIndicator.classList.add('active');
        cameraBox.classList.add('enabled');
        gestureFeedback.classList.add('enabled');
        gestureGuide.style.display = 'block';
        updateDictationStatus('Status: Ready (Make fist to start)', '#666');
        
        if (!hands) {
          initializeGestureSystem();
        }
        
        if (camera) {
          camera.start();
        }
      } else {
        btn.classList.remove('active');
        btn.setAttribute('aria-pressed', 'false');
        gestureIndicator.classList.remove('active');
        cameraBox.classList.remove('enabled');
        gestureFeedback.classList.remove('enabled');
        gestureGuide.style.display = 'none';
        
        if (camera) {
          camera.stop();
        }
        
        if (isRecognizing && recognition) {
          recognition.stop();
          isRecognizing = false;
          isDictationActive = false;
        }
      }
    }

    function initializeGestureSystem() {
      if (!SpeechRecognition) {
        updateDictationStatus('Browser does not support voice recognition', 'red');
        gestureStatusText.innerText = "Voice control not supported";
        return;
      }

      hands = new Hands({locateFile: (file) => {
        return `https://cdn.jsdelivr.net/npm/@mediapipe/hands/${file}`;
      }});

      hands.setOptions({
        maxNumHands: 1,
        modelComplexity: 1,
        minDetectionConfidence: 0.7,
        minTrackingConfidence: 0.7
      });

      hands.onResults(onResults);

      camera = new Camera(videoElement, {
        onFrame: async () => {
          await hands.send({image: videoElement});
        },
        width: 320,
        height: 240
      });
    }

    // ========================================
    // KEYBOARD SHORTCUT
    // ========================================
    
    document.addEventListener('keydown', (e) => {
      if (e.altKey && e.key === 'h') {
        e.preventDefault();
        toggleGestureControl();
      }
    });

    // ========================================
    // DRAGGABLE WINDOWS
    // ========================================
    
    function makeDraggable(element, handle) {
      let pos1 = 0, pos2 = 0, pos3 = 0, pos4 = 0;
      let isDragging = false;

      handle.onmousedown = dragMouseDown;

      function dragMouseDown(e) {
        e.preventDefault();
        isDragging = true;
        element.classList.add('dragging');
        
        pos3 = e.clientX;
        pos4 = e.clientY;
        
        document.onmouseup = closeDragElement;
        document.onmousemove = elementDrag;
      }

      function elementDrag(e) {
        if (!isDragging) return;
        
        e.preventDefault();
        
        pos1 = pos3 - e.clientX;
        pos2 = pos4 - e.clientY;
        pos3 = e.clientX;
        pos4 = e.clientY;
        
        let newTop = element.offsetTop - pos2;
        let newLeft = element.offsetLeft - pos1;
        
        // Keep window within viewport
        const maxX = window.innerWidth - element.offsetWidth;
        const maxY = window.innerHeight - element.offsetHeight;
        
        newLeft = Math.max(0, Math.min(newLeft, maxX));
        newTop = Math.max(0, Math.min(newTop, maxY));
        
        element.style.top = newTop + "px";
        element.style.left = newLeft + "px";
        element.style.right = "auto";
        element.style.bottom = "auto";
      }

      function closeDragElement() {
        isDragging = false;
        element.classList.remove('dragging');
        document.onmouseup = null;
        document.onmousemove = null;
      }
    }

    // Make camera window draggable by header
    const cameraDragHandle = document.getElementById('camera-drag-handle');
    makeDraggable(cameraBox, cameraDragHandle);

    // Make feedback box draggable
    makeDraggable(gestureFeedback, gestureFeedback);
  </script>
</body>
</html>