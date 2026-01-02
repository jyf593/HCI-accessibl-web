// script_deaf.js - Deaf/Hard of Hearing Specific Features
(function() {
  'use strict';

  // Comprehensive Programming Glossary with Descriptions
  const programmingGlossary = {
    'API': {
      term: 'API',
      full: 'Application Programming Interface',
      description: 'A set of rules that allows different software applications to communicate with each other. Like a menu in a restaurant that tells you what dishes are available.',
      example: 'When you use a weather app, it uses an API to get weather data from a server.',
      signVideo: 'api_sign.mp4',
      category: 'General'
    },
    'Bug': {
      term: 'Bug',
      full: 'Software Bug',
      description: 'An error or flaw in a program that causes it to produce incorrect results or behave unexpectedly.',
      example: 'If your calculator app shows 2+2=5, that\'s a bug!',
      signVideo: 'bug_sign.mp4',
      category: 'Debugging'
    },
    'Variable': {
      term: 'Variable',
      full: 'Variable',
      description: 'A container that stores data values. Think of it as a labeled box where you can put information.',
      example: 'let age = 25; // "age" is a variable storing the number 25',
      signVideo: 'variable_sign.mp4',
      category: 'Basics'
    },
    'Function': {
      term: 'Function',
      full: 'Function',
      description: 'A reusable block of code that performs a specific task. Like a recipe that you can use multiple times.',
      example: 'function greet(name) { return "Hello " + name; }',
      signVideo: 'function_sign.mp4',
      category: 'Basics'
    },
    'Loop': {
      term: 'Loop',
      full: 'Loop',
      description: 'A programming structure that repeats a block of code multiple times until a condition is met.',
      example: 'for (let i = 0; i < 5; i++) { console.log(i); } // Prints 0,1,2,3,4',
      signVideo: 'loop_sign.mp4',
      category: 'Control Flow'
    },
    'Array': {
      term: 'Array',
      full: 'Array',
      description: 'A collection of items stored in a single variable. Like a list of things in order.',
      example: 'let fruits = ["apple", "banana", "orange"];',
      signVideo: 'array_sign.mp4',
      category: 'Data Structures'
    },
    'Object': {
      term: 'Object',
      full: 'Object',
      description: 'A collection of related data and functions grouped together. Like a container with labeled compartments.',
      example: 'let person = { name: "John", age: 30, job: "Developer" };',
      signVideo: 'object_sign.mp4',
      category: 'Data Structures'
    },
    'String': {
      term: 'String',
      full: 'String',
      description: 'A sequence of characters representing text. Always enclosed in quotes.',
      example: 'let message = "Hello World!";',
      signVideo: 'string_sign.mp4',
      category: 'Data Types'
    },
    'Integer': {
      term: 'Integer',
      full: 'Integer',
      description: 'A whole number without decimals. Can be positive, negative, or zero.',
      example: 'let count = 42; let temperature = -5;',
      signVideo: 'integer_sign.mp4',
      category: 'Data Types'
    },
    'Boolean': {
      term: 'Boolean',
      full: 'Boolean',
      description: 'A data type with only two values: true or false. Used for yes/no decisions.',
      example: 'let isLoggedIn = true; let hasPermission = false;',
      signVideo: 'boolean_sign.mp4',
      category: 'Data Types'
    },
    'Class': {
      term: 'Class',
      full: 'Class',
      description: 'A blueprint for creating objects. Defines the properties and methods that objects will have.',
      example: 'class Car { constructor(brand) { this.brand = brand; } }',
      signVideo: 'class_sign.mp4',
      category: 'OOP'
    },
    'Method': {
      term: 'Method',
      full: 'Method',
      description: 'A function that belongs to an object or class. An action that an object can perform.',
      example: 'car.start(); // "start" is a method of the car object',
      signVideo: 'method_sign.mp4',
      category: 'OOP'
    },
    'Conditional': {
      term: 'Conditional',
      full: 'Conditional Statement',
      description: 'Code that executes different actions based on whether a condition is true or false.',
      example: 'if (age >= 18) { console.log("Adult"); } else { console.log("Minor"); }',
      signVideo: 'conditional_sign.mp4',
      category: 'Control Flow'
    },
    'Syntax': {
      term: 'Syntax',
      full: 'Syntax',
      description: 'The set of rules that define how code must be written in a programming language.',
      example: 'Missing a semicolon or bracket can cause a syntax error.',
      signVideo: 'syntax_sign.mp4',
      category: 'General'
    },
    'Debug': {
      term: 'Debug',
      full: 'Debugging',
      description: 'The process of finding and fixing errors (bugs) in your code.',
      example: 'Using console.log() to check variable values is a debugging technique.',
      signVideo: 'debug_sign.mp4',
      category: 'Debugging'
    },
    'Algorithm': {
      term: 'Algorithm',
      full: 'Algorithm',
      description: 'A step-by-step procedure for solving a problem or completing a task.',
      example: 'A recipe is an algorithm for cooking a dish.',
      signVideo: 'algorithm_sign.mp4',
      category: 'General'
    },
    'Parameter': {
      term: 'Parameter',
      full: 'Parameter',
      description: 'A variable in a function definition that receives values when the function is called.',
      example: 'function greet(name) { } // "name" is a parameter',
      signVideo: 'parameter_sign.mp4',
      category: 'Functions'
    },
    'Return': {
      term: 'Return',
      full: 'Return Statement',
      description: 'Sends a value back from a function to where it was called.',
      example: 'function add(a, b) { return a + b; } // Returns the sum',
      signVideo: 'return_sign.mp4',
      category: 'Functions'
    },
    'Database': {
      term: 'Database',
      full: 'Database',
      description: 'An organized collection of data stored electronically. Like a digital filing cabinet.',
      example: 'MySQL, PostgreSQL, and MongoDB are types of databases.',
      signVideo: 'database_sign.mp4',
      category: 'Backend'
    },
    'Framework': {
      term: 'Framework',
      full: 'Framework',
      description: 'A pre-built structure that provides tools and guidelines for building software more easily.',
      example: 'React, Angular, and Vue are JavaScript frameworks.',
      signVideo: 'framework_sign.mp4',
      category: 'General'
    }
  };

  // State management
  let state = {
    captionsEnabled: true,
    visualAlertsEnabled: true,
    flashAlertsEnabled: false,
    currentFilter: 'all'
  };

  // Toggle Functions
  window.toggleCaptions = function() {
    state.captionsEnabled = !state.captionsEnabled;
    const btn = document.getElementById('btn-captions');
    if (btn) {
      btn.setAttribute('aria-pressed', state.captionsEnabled);
      btn.classList.toggle('active', state.captionsEnabled);
    }
    
    const subtitles = document.getElementById('subtitles');
    if (subtitles) {
      subtitles.style.display = state.captionsEnabled ? 'block' : 'none';
    }
    
    showVisualNotification(
      state.captionsEnabled ? '📝 Captions Enabled' : '📝 Captions Disabled',
      'success'
    );
  };

  window.toggleVisualAlerts = function() {
    state.visualAlertsEnabled = !state.visualAlertsEnabled;
    const btn = document.getElementById('btn-visual-alerts');
    if (btn) {
      btn.setAttribute('aria-pressed', state.visualAlertsEnabled);
      btn.classList.toggle('active', state.visualAlertsEnabled);
    }
    
    showVisualNotification(
      state.visualAlertsEnabled ? '🔔 Visual Alerts Enabled' : '🔔 Visual Alerts Disabled',
      'success'
    );
  };

  window.toggleFlashAlerts = function() {
    state.flashAlertsEnabled = !state.flashAlertsEnabled;
    const btn = document.getElementById('btn-flash-alerts');
    if (btn) {
      btn.setAttribute('aria-pressed', state.flashAlertsEnabled);
      btn.classList.toggle('active', state.flashAlertsEnabled);
    }
    
    if (state.flashAlertsEnabled) {
      flashScreen();
    }
    
    showVisualNotification(
      state.flashAlertsEnabled ? '💡 Flash Alerts Enabled' : '💡 Flash Alerts Disabled',
      'success'
    );
  };

  // Visual notification function
  window.showVisualNotification = function(message, type = 'info') {
    if (!state.visualAlertsEnabled) return;
    
    const notification = document.getElementById('visual-notifications');
    const icon = document.getElementById('notification-icon');
    const text = document.getElementById('notification-text');
    
    if (!notification || !icon || !text) return;
    
    // Set icon based on type
    const icons = {
      'info': 'ℹ️',
      'success': '✅',
      'warning': '⚠️',
      'error': '❌'
    };
    
    icon.textContent = icons[type] || icons['info'];
    text.textContent = message;
    
    notification.classList.remove('hidden');
    notification.classList.add('show');
    
    // Flash effect if enabled
    if (state.flashAlertsEnabled) {
      flashScreen();
    }
    
    // Hide after 4 seconds
    setTimeout(() => {
      notification.classList.remove('show');
      setTimeout(() => {
        notification.classList.add('hidden');
      }, 300);
    }, 4000);
  };

  // Flash screen effect
  function flashScreen() {
    const body = document.body;
    body.classList.add('flash-alert');
    setTimeout(() => {
      body.classList.remove('flash-alert');
    }, 500);
  }

  // Show Full Glossary Modal
  window.showGlossary = function() {
    const modal = createGlossaryModal();
    document.body.appendChild(modal);
    
    // Focus on search input
    setTimeout(() => {
      const searchInput = document.getElementById('glossary-search');
      if (searchInput) searchInput.focus();
    }, 100);
    
    showVisualNotification('📚 Programming Glossary Opened', 'info');
  };

  // Create Glossary Modal
  function createGlossaryModal() {
    const modal = document.createElement('div');
    modal.id = 'glossary-modal';
    modal.className = 'modal-overlay';
    modal.setAttribute('role', 'dialog');
    modal.setAttribute('aria-labelledby', 'glossary-modal-title');
    modal.setAttribute('aria-modal', 'true');
    
    const categories = [...new Set(Object.values(programmingGlossary).map(item => item.category))];
    
    modal.innerHTML = `
      <div class="modal-content glossary-modal">
        <div class="modal-header">
          <h2 id="glossary-modal-title">🤟 Programming Terms Glossary</h2>
          <button class="close-btn" onclick="closeGlossary()" aria-label="Close glossary">✕</button>
        </div>
        
        <div class="modal-body">
          <div class="glossary-controls">
            <input 
              type="search" 
              id="glossary-search" 
              placeholder="🔍 Search terms..." 
              aria-label="Search glossary terms"
              oninput="filterGlossary(this.value)"
            />
            
            <div class="filter-buttons" role="group" aria-label="Filter by category">
              <button class="filter-btn active" onclick="filterByCategory('all')" data-category="all">
                All Terms
              </button>
              ${categories.map(cat => `
                <button class="filter-btn" onclick="filterByCategory('${cat}')" data-category="${cat}">
                  ${cat}
                </button>
              `).join('')}
            </div>
          </div>
          
          <div id="glossary-list" class="glossary-list">
            ${renderGlossaryItems(Object.values(programmingGlossary))}
          </div>
        </div>
      </div>
    `;
    
    // Close on backdrop click
    modal.addEventListener('click', function(e) {
      if (e.target === modal) {
        closeGlossary();
      }
    });
    
    // Close on Escape key
    document.addEventListener('keydown', function escapeHandler(e) {
      if (e.key === 'Escape') {
        closeGlossary();
        document.removeEventListener('keydown', escapeHandler);
      }
    });
    
    return modal;
  }

  // Render Glossary Items
  function renderGlossaryItems(items) {
    return items.map(item => `
      <div class="glossary-card" data-category="${item.category}">
        <div class="glossary-card-header">
          <h3>${item.term}</h3>
          <button 
            class="sign-btn" 
            onclick="showSignLanguageVideo('${item.term}')"
            aria-label="Show sign language for ${item.term}"
          >
            🤟 Sign Language
          </button>
        </div>
        <p class="glossary-full"><strong>${item.full}</strong></p>
        <p class="glossary-description">${item.description}</p>
        <div class="glossary-example">
          <strong>Example:</strong>
          <code>${escapeHtml(item.example)}</code>
        </div>
        <span class="glossary-category">${item.category}</span>
      </div>
    `).join('');
  }

  // Filter Glossary by Search
  window.filterGlossary = function(searchTerm) {
    const items = Object.values(programmingGlossary);
    const filtered = items.filter(item => 
      item.term.toLowerCase().includes(searchTerm.toLowerCase()) ||
      item.full.toLowerCase().includes(searchTerm.toLowerCase()) ||
      item.description.toLowerCase().includes(searchTerm.toLowerCase())
    );
    
    const glossaryList = document.getElementById('glossary-list');
    if (glossaryList) {
      glossaryList.innerHTML = renderGlossaryItems(filtered);
      
      // Apply current category filter
      if (state.currentFilter !== 'all') {
        filterByCategory(state.currentFilter);
      }
    }
  };

  // Filter by Category
  window.filterByCategory = function(category) {
    state.currentFilter = category;
    
    // Update active button
    document.querySelectorAll('.filter-btn').forEach(btn => {
      btn.classList.toggle('active', btn.dataset.category === category);
    });
    
    // Filter items
    const cards = document.querySelectorAll('.glossary-card');
    cards.forEach(card => {
      if (category === 'all' || card.dataset.category === category) {
        card.style.display = 'block';
      } else {
        card.style.display = 'none';
      }
    });
  };

  // Close Glossary
  window.closeGlossary = function() {
    const modal = document.getElementById('glossary-modal');
    if (modal) {
      modal.remove();
    }
  };

  // Show Sign Language Video
  window.showSignLanguageVideo = function(term) {
    const glossaryItem = programmingGlossary[term];
    
    if (!glossaryItem) {
      showVisualNotification('❌ Term not found', 'error');
      return;
    }
    
    const modal = createVideoModal(glossaryItem);
    document.body.appendChild(modal);
    
    showVisualNotification(`🎥 Showing sign for: ${term}`, 'info');
  };

  // Create Video Modal
  function createVideoModal(item) {
    const modal = document.createElement('div');
    modal.id = 'video-modal';
    modal.className = 'modal-overlay';
    modal.setAttribute('role', 'dialog');
    modal.setAttribute('aria-labelledby', 'video-modal-title');
    modal.setAttribute('aria-modal', 'true');
    
    modal.innerHTML = `
      <div class="modal-content video-modal">
        <div class="modal-header">
          <h2 id="video-modal-title">🤟 Sign Language: ${item.term}</h2>
          <button class="close-btn" onclick="closeVideoModal()" aria-label="Close video">✕</button>
        </div>
        
        <div class="modal-body">
          <div class="video-container">
            <!-- Placeholder for sign language video -->
            <div class="video-placeholder">
              <div class="video-icon">🤟</div>
              <p><strong>${item.term}</strong></p>
              <p class="video-info">Sign Language Video</p>
              <p class="muted">In a real implementation, this would show an actual sign language video demonstration of the term "${item.term}"</p>
              <button class="primary-btn" onclick="playVideo()">▶️ Play Video</button>
            </div>
          </div>
          
          <div class="video-details">
            <h3>📝 Term Details</h3>
            <p><strong>Full Name:</strong> ${item.full}</p>
            <p><strong>Description:</strong> ${item.description}</p>
            <div class="example-box">
              <strong>Example:</strong>
              <code>${escapeHtml(item.example)}</code>
            </div>
          </div>
          
          <div class="video-controls">
            <button class="control-btn" onclick="slowDownVideo()">🐌 Slow Motion</button>
            <button class="control-btn" onclick="repeatVideo()">🔄 Repeat</button>
            <button class="control-btn" onclick="showStepByStep()">👣 Step-by-Step</button>
          </div>
        </div>
      </div>
    `;
    
    // Close on backdrop click
    modal.addEventListener('click', function(e) {
      if (e.target === modal) {
        closeVideoModal();
      }
    });
    
    return modal;
  }

  // Video Control Functions
  window.playVideo = function() {
    showVisualNotification('▶️ Playing sign language video', 'info');
    // In real implementation, this would control actual video playback
  };

  window.slowDownVideo = function() {
    showVisualNotification('🐌 Slowed down to 0.5x speed', 'success');
  };

  window.repeatVideo = function() {
    showVisualNotification('🔄 Video will repeat', 'success');
  };

  window.showStepByStep = function() {
    showVisualNotification('👣 Showing step-by-step breakdown', 'info');
  };

  // Close Video Modal
  window.closeVideoModal = function() {
    const modal = document.getElementById('video-modal');
    if (modal) {
      modal.remove();
    }
  };

  // Template Functions
  window.applyTemplate = function(template) {
    const questionInput = document.getElementById('question');
    if (questionInput) {
      questionInput.value = template;
      questionInput.focus();
      showVisualNotification('✅ Template applied', 'success');
    }
  };

  // Utility function
  function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
  }

  // Initialize on page load
  document.addEventListener('DOMContentLoaded', function() {
    console.log('Deaf/HoH mode initialized');
    console.log(`Loaded ${Object.keys(programmingGlossary).length} glossary terms`);
    
    // Show welcome notification
    setTimeout(() => {
      showVisualNotification('👋 Welcome to Deaf/HoH Mode - All features optimized for visual communication', 'info');
    }, 500);
  });

})();