// script_visual.js - Visual Impairment Support Features (Unified)
(function() {
  'use strict';

  // Global state
  const visualState = {
    textSize: 'large',
    colorScheme: 'dark',
    speechRate: 1.0,
    isSpeaking: false,
    recognition: null,
    isListening: false
  };

  // Speech synthesis
  const synth = window.speechSynthesis;
  const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;

  // Initialize
  document.addEventListener('DOMContentLoaded', function() {
    initializeVisualMode();
    loadUserPreferences();
    setupEventListeners();
    announceWelcome();
  });

  function initializeVisualMode() {
    // Set default text size
    document.body.classList.add('text-large');
    
    console.log('✅ Visual support mode loaded');
    announce('Visual support mode activated. All features ready.');
  }

  function announceWelcome() {
    setTimeout(() => {
      speakText('Welcome to the AI Coding Assistant with Visual Support. ' +
                'You can use voice input for questions or type with your keyboard. ' +
                'Press Alt plus V for voice input, or Alt plus R to read the answer.');
    }, 1000);
  }

  // ==================== Speech Functions ====================

  window.speakText = function(text, interrupt = true) {
    if (!synth) {
      console.error('Speech synthesis not supported');
      return;
    }

    if (interrupt) {
      synth.cancel();
    }

    const utterance = new SpeechSynthesisUtterance(text);
    utterance.lang = 'en-US';
    utterance.rate = visualState.speechRate;
    utterance.pitch = 1.0;
    utterance.volume = 1.0;

    utterance.onstart = () => {
      visualState.isSpeaking = true;
    };

    utterance.onend = () => {
      visualState.isSpeaking = false;
    };

    synth.speak(utterance);
  };

  window.stopSpeaking = function() {
    if (synth) {
      synth.cancel();
      visualState.isSpeaking = false;
      announce('Speech stopped');
    }
  };

  window.speakOutput = function() {
    const output = document.getElementById('output');
    if (!output) return;

    const text = output.innerText.trim();
    if (!text || text.includes('will appear here')) {
      speakText('No answer yet. Please enter a question and generate an answer first.');
      return;
    }

    speakText('Reading answer: ' + text);
    announce('Reading answer');
  };

  window.speakQuestion = function() {
    const question = document.getElementById('question');
    if (!question) return;

    const text = question.value.trim();
    if (!text) {
      speakText('Question field is empty');
      return;
    }

    speakText('Your question is: ' + text);
  };

  window.setSpeechRate = function(rate) {
    visualState.speechRate = rate;
    
    // Update button states
    document.querySelectorAll('.btn-rate').forEach(btn => {
      btn.classList.remove('active');
    });
    
    const rates = { 0.7: 0, 1.0: 1, 1.5: 2 };
    const buttons = document.querySelectorAll('.btn-rate');
    if (buttons[rates[rate]]) {
      buttons[rates[rate]].classList.add('active');
    }

    const rateName = rate === 0.7 ? 'slow' : rate === 1.0 ? 'normal' : 'fast';
    speakText('Speech rate set to ' + rateName);
    savePreferences();
  };

  // ==================== Voice Input ====================

  window.startVoiceInput = function() {
    if (!SpeechRecognition) {
      alert('Voice recognition is not supported in your browser. Please use Chrome, Edge, or Safari.');
      speakText('Sorry, voice recognition is not supported in your browser.');
      return;
    }

    if (visualState.isListening) {
      stopVoiceInput();
      return;
    }

    const recognition = new SpeechRecognition();
    recognition.lang = 'en-US';
    recognition.continuous = false;
    recognition.interimResults = false;

    recognition.onstart = () => {
      visualState.isListening = true;
      const voiceStatus = document.getElementById('voice-status');
      if (voiceStatus) voiceStatus.classList.remove('hidden');
      
      const btn = document.getElementById('btn-voice-input');
      if (btn) btn.setAttribute('aria-pressed', 'true');
      
      speakText('Please speak your question', true);
      announce('Listening...');
    };

    recognition.onresult = (event) => {
      const transcript = event.results[0][0].transcript;
      const questionField = document.getElementById('question');
      if (questionField) {
        questionField.value = transcript;
        speakText('Recognized: ' + transcript);
        announce('Voice input complete');
      }
    };

    recognition.onerror = (event) => {
      console.error('Speech recognition error:', event.error);
      speakText('Voice recognition error. Please try again.');
      stopVoiceInput();
    };

    recognition.onend = () => {
      stopVoiceInput();
    };

    visualState.recognition = recognition;
    recognition.start();
  };

  function stopVoiceInput() {
    if (visualState.recognition) {
      visualState.recognition.stop();
      visualState.recognition = null;
    }
    visualState.isListening = false;
    
    const voiceStatus = document.getElementById('voice-status');
    if (voiceStatus) voiceStatus.classList.add('hidden');
    
    const btn = document.getElementById('btn-voice-input');
    if (btn) btn.setAttribute('aria-pressed', 'false');
  }

  // ==================== Text Size ====================

  window.changeTextSize = function(size) {
    // Remove all text size classes
    document.body.classList.remove('text-large', 'text-xlarge', 'text-xxlarge');
    
    // Add new text size class
    if (size !== 'normal') {
      document.body.classList.add('text-' + size);
    }
    visualState.textSize = size;

    // Update button states
    document.querySelectorAll('.btn-size').forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');

    const sizeNames = {
      normal: 'normal',
      large: 'large',
      xlarge: 'extra large',
      xxlarge: 'double extra large'
    };

    speakText('Text size set to ' + sizeNames[size]);
    announce('Text size: ' + sizeNames[size]);
    savePreferences();
  };

  // ==================== Color Scheme ====================

  window.toggleColorScheme = function() {
    const schemes = ['dark', 'light', 'blue'];
    const currentIndex = schemes.indexOf(visualState.colorScheme);
    const nextIndex = (currentIndex + 1) % schemes.length;
    const nextScheme = schemes[nextIndex];

    // Remove all scheme classes
    document.body.classList.remove('scheme-light', 'scheme-blue');
    
    // Add new scheme class
    if (nextScheme !== 'dark') {
      document.body.classList.add('scheme-' + nextScheme);
    }

    visualState.colorScheme = nextScheme;

    const schemeNames = {
      dark: 'Yellow on Black',
      light: 'Black on White',
      blue: 'Yellow on Blue'
    };

    const text = schemeNames[nextScheme];
    const schemeText = document.getElementById('color-scheme-text');
    if (schemeText) schemeText.textContent = text;
    
    speakText('Color scheme changed to ' + text);
    announce('Color scheme: ' + text);
    savePreferences();
  };

  // ==================== Content Generation ====================

  window.generateAnswer = function() {
    const questionField = document.getElementById('question');
    const output = document.getElementById('output');
    const progress = document.getElementById('progress-container');

    if (!questionField || !output) return;

    const question = questionField.value.trim();
    if (!question) {
      speakText('Please enter a question first');
      announce('Please enter a question', 'assertive');
      questionField.focus();
      return;
    }

    // Show progress
    if (progress) progress.classList.remove('hidden');
    output.innerHTML = '<p class="placeholder">Generating answer, please wait...</p>';
    
    speakText('Generating answer, please wait', true);
    announce('Generating answer');

    // Simulate API call
    setTimeout(() => {
      const answer = generateMockAnswer(question);
      output.innerHTML = formatAnswer(answer);
      
      if (progress) progress.classList.add('hidden');
      
      // Extract and display steps
      const steps = extractSteps(answer);
      displaySteps(steps);
      
      speakText('Answer generated. Press Alt plus R to read it aloud.');
      announce('Answer generated');
      output.focus();
    }, 2000);
  };

  function generateMockAnswer(question) {
    const lowerQ = question.toLowerCase();

    if (lowerQ.includes('reverse') || lowerQ.includes('backward')) {
      return `To reverse a string in Python, the simplest method is using slicing:

<strong>Code Example:</strong>

<pre><code>text = "Hello"
reversed_text = text[::-1]
print(reversed_text)  # Output: olleH</code></pre>

<strong>Explanation:</strong>

Step 1: [::-1] is Python's slicing syntax
Step 2: The first colon means start from the beginning
Step 3: The second colon means go to the end
Step 4: -1 means step backward by 1, reversing the string

This method is simple and efficient for beginners.`;
    }

    if (lowerQ.includes('loop') || lowerQ.includes('repeat')) {
      return `Python has two main types of loops:

<strong>For Loop:</strong>

<pre><code>for i in range(5):
    print("Iteration", i+1)
</code></pre>

Step 1: This prints 5 times, from iteration 1 to 5

<strong>While Loop:</strong>

<pre><code>count = 0
while count < 5:
    print("Count:", count)
    count = count + 1
</code></pre>

Step 2: Use for loops when you know the number of iterations
Step 3: Use while loops for conditional repetition`;
    }

    // Default answer
    return `Answer to "${question}":

<strong>Step 1: Understand the Problem</strong>
First, analyze what the question is asking for.

<strong>Step 2: Design a Solution</strong>
Choose the appropriate method and tools.

<strong>Step 3: Write the Code</strong>

<pre><code># Sample code here
def solve_problem():
    # Implement your logic
    pass
</code></pre>

<strong>Step 4: Test and Verify</strong>
Run the code and check the results.

Need more detailed explanation?`;
  }

  function formatAnswer(text) {
    // Simple formatting, preserving HTML tags
    return text.replace(/\n\n/g, '</p><p>')
               .replace(/^/, '<p>')
               .replace(/$/, '</p>');
  }

  function extractSteps(text) {
    // Extract steps from the answer
    const stepRegex = /Step \d+:([^<]+?)(?=Step \d+:|$)/gis;
    const matches = text.match(stepRegex);
    
    if (!matches || matches.length === 0) {
      return ['Answer generated. Review the content above for details.'];
    }
    
    return matches.map(step => step.replace(/Step \d+:/i, '').trim());
  }

  function displaySteps(steps) {
    const stepsList = document.getElementById('steps-list');
    if (!stepsList || steps.length === 0) return;
    
    stepsList.innerHTML = '';
    steps.forEach((step) => {
      const li = document.createElement('li');
      li.textContent = step;
      stepsList.appendChild(li);
    });
    
    announce(`${steps.length} steps created to help you understand`);
  }

  // ==================== Helper Functions ====================

  window.applyTemplate = function(text) {
    const questionField = document.getElementById('question');
    if (questionField) {
      questionField.value = text;
      questionField.focus();
      speakText('Template applied: ' + text.substring(0, 30));
      announce('Template applied');
    }
  };

  window.clearInput = function() {
    const questionField = document.getElementById('question');
    if (questionField) {
      questionField.value = '';
      questionField.focus();
      speakText('Input cleared');
      announce('Input cleared');
    }
  };

  window.copyOutput = function() {
    const output = document.getElementById('output');
    if (!output) return;

    const text = output.innerText;
    navigator.clipboard.writeText(text).then(() => {
      speakText('Answer copied to clipboard');
      announce('Copied');
    }).catch(() => {
      speakText('Copy failed');
      announce('Copy failed', 'assertive');
    });
  };

  window.downloadOutput = function() {
    const output = document.getElementById('output');
    if (!output) return;

    const text = output.innerText;
    const blob = new Blob([text], { type: 'text/plain;charset=utf-8' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'coding-answer.txt';
    a.click();
    URL.revokeObjectURL(url);
    
    speakText('Answer downloaded');
    announce('Downloaded');
  };

  window.submitFeedback = function(type) {
    const messages = {
      helpful: 'Thank you for your feedback! Glad the answer was helpful.',
      confusing: 'Thank you for the feedback. We will improve answer quality.',
      'need-help': 'Thank you for letting us know. Consider asking a follow-up question.'
    };

    speakText(messages[type] || 'Thank you for your feedback');
    announce('Feedback submitted');
  };

  // ==================== Utility Functions ====================

  window.announce = function(message, priority = 'polite') {
    const announcer = document.getElementById('sr-announcer');
    if (announcer) {
      announcer.setAttribute('aria-live', priority);
      announcer.textContent = message;
      setTimeout(() => announcer.textContent = '', 100);
    }
    console.log('📢', message);
  };

  function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
  }

  // ==================== Keyboard Shortcuts ====================

  function setupEventListeners() {
    document.addEventListener('keydown', function(e) {
      // Alt + letter shortcuts
      if (e.altKey) {
        switch(e.key.toLowerCase()) {
          case 'q':
            e.preventDefault();
            document.getElementById('question')?.focus();
            speakText('Question input field');
            break;
          case 'g':
            e.preventDefault();
            generateAnswer();
            break;
          case 'r':
            e.preventDefault();
            speakOutput();
            break;
          case 'v':
            e.preventDefault();
            startVoiceInput();
            break;
          case 's':
            e.preventDefault();
            stopSpeaking();
            break;
        }
      }

      // Escape to stop speech
      if (e.key === 'Escape') {
        stopSpeaking();
        stopVoiceInput();
      }

      // Ctrl/Cmd + Enter to generate
      if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
        const question = document.getElementById('question');
        if (document.activeElement === question) {
          e.preventDefault();
          generateAnswer();
        }
      }
    });

    // Add focus announcements for better navigation
    document.querySelectorAll('button, a, input, textarea').forEach(el => {
      el.addEventListener('focus', function() {
        const label = this.getAttribute('aria-label') || 
                     this.textContent?.trim() || 
                     this.placeholder || '';
        if (label && !visualState.isSpeaking) {
          // Announce focus without interrupting current speech
          setTimeout(() => {
            if (!visualState.isSpeaking) {
              speakText(label, false);
            }
          }, 100);
        }
      });
    });
  }

  // ==================== Preferences ====================

  function savePreferences() {
    const prefs = {
      textSize: visualState.textSize,
      colorScheme: visualState.colorScheme,
      speechRate: visualState.speechRate
    };
    localStorage.setItem('visual-prefs', JSON.stringify(prefs));
  }

  function loadUserPreferences() {
    const saved = localStorage.getItem('visual-prefs');
    if (saved) {
      try {
        const prefs = JSON.parse(saved);
        
        if (prefs.textSize) {
          visualState.textSize = prefs.textSize;
          if (prefs.textSize !== 'normal') {
            document.body.classList.add('text-' + prefs.textSize);
          }
        }
        
        if (prefs.colorScheme && prefs.colorScheme !== 'dark') {
          visualState.colorScheme = prefs.colorScheme;
          document.body.classList.add('scheme-' + prefs.colorScheme);
        }
        
        if (prefs.speechRate) {
          visualState.speechRate = prefs.speechRate;
        }
        
        console.log('✅ User preferences loaded');
      } catch (e) {
        console.error('Failed to load preferences:', e);
      }
    }
  }

  console.log('✅ Visual support script loaded');
})();