// script_motor.js - Motor Impairment Specific Features
(function() {
  'use strict';

  // Auto-enable features for motor impairment mode
  document.addEventListener('DOMContentLoaded', function() {
    // Enable large buttons
    document.body.classList.add('large-buttons');
    
    // Enable keyboard-only mode
    state.keyboardOnlyMode = true;
    document.body.classList.add('keyboard-only');
    
    // Enable hover assist
    document.body.classList.add('hover-assist');
    
    // Set click delay
    state.clickDelay = 300;
    
    // Enable sticky keys
    state.stickyKeysActive = true;
    
    announce('Motor accessibility mode activated. Large buttons and keyboard navigation enabled.');
  });

  // Enhanced keyboard shortcuts with number keys
  document.addEventListener('keydown', function(e) {
    // Number keys 1-3 for templates
    if (!e.altKey && !e.ctrlKey && ['1', '2', '3'].includes(e.key)) {
      const buttons = document.querySelectorAll('.template-btn');
      const index = parseInt(e.key) - 1;
      if (buttons[index]) {
        e.preventDefault();
        buttons[index].click();
        announce(`Template ${e.key} selected`);
      }
    }
    
    // Letter keys for actions
    if (!e.altKey && !e.ctrlKey) {
      switch(e.key.toLowerCase()) {
        case 'g':
          if (document.activeElement.tagName !== 'TEXTAREA') {
            e.preventDefault();
            document.getElementById('generate-btn').click();
          }
          break;
        case 'c':
          if (document.activeElement.tagName !== 'TEXTAREA' && e.ctrlKey) {
            // Let Ctrl+C work normally
            return;
          } else if (document.activeElement.tagName !== 'TEXTAREA') {
            e.preventDefault();
            clearInput();
          }
          break;
        case 'p':
          if (document.activeElement.tagName !== 'TEXTAREA') {
            e.preventDefault();
            copyOutput();
          }
          break;
      }
    }
  });

  // Click delay implementation
  let lastClickTime = 0;
  document.addEventListener('click', function(e) {
    const now = Date.now();
    if (state.clickDelay > 0 && (now - lastClickTime) < state.clickDelay) {
      e.preventDefault();
      e.stopPropagation();
      announce('Click registered. Please wait before clicking again.');
      return false;
    }
    lastClickTime = now;
  }, true);

  // Extended hover time for hover assist
  if (document.body.classList.contains('hover-assist')) {
    const style = document.createElement('style');
    style.textContent = `
      .hover-assist button:hover,
      .hover-assist .template-btn:hover {
        transition-delay: 0.5s;
      }
    `;
    document.head.appendChild(style);
  }

  console.log('Motor accessibility mode script loaded');
})();