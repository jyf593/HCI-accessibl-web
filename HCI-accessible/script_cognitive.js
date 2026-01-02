// script_cognitive.js - Cognitive Support / Beginner Specific Features
(function() {
  'use strict';

  // Auto-enable features for cognitive/beginner mode
  document.addEventListener('DOMContentLoaded', function() {
    // Enable simplified mode
    state.simpleMode = true;
    
    // Enable step-by-step mode
    state.stepByStepMode = true;
    
    // Enable visual aids
    document.body.classList.add('enhanced-visuals');
    
    // Enable reading mode
    const output = document.getElementById('output');
    if (output) {
      output.classList.add('reading-mode');
    }
    
    announce('Beginner-friendly mode activated. All responses will use simple language.');
  });

  // Enhanced simplification for cognitive mode
  window.simplifyResponse = function(text) {
    let simplified = text;
    
    // More comprehensive term replacements
    const replacements = {
      'function': 'small program',
      'variable': 'storage box',
      'parameter': 'input',
      'argument': 'input',
      'return': 'give back',
      'define': 'create',
      'declare': 'create',
      'implement': 'build',
      'iteration': 'repeat',
      'loop': 'repeat',
      'algorithm': 'step-by-step plan',
      'array': 'list',
      'object': 'container',
      'method': 'action',
      'class': 'blueprint',
      'instance': 'copy',
      'constructor': 'builder',
      'inheritance': 'copying features',
      'boolean': 'true or false',
      'integer': 'whole number',
      'string': 'text',
      'execute': 'run',
      'compile': 'prepare',
      'debug': 'fix errors',
      'syntax': 'grammar rules',
      'conditional': 'if-then',
      'expression': 'formula'
    };
    
    for (let [tech, simple] of Object.entries(replacements)) {
      const regex = new RegExp('\\b' + tech + '\\b', 'gi');
      simplified = simplified.replace(regex, simple);
    }
    
    // Add helpful prefix
    simplified = "ðŸŒŸ Simple Explanation:\n\n" + simplified;
    
    // Add encouraging suffix
    simplified += "\n\nðŸ’¡ Don't worry if this seems hard at first. Programming takes practice, and you're doing great by asking questions!";
    
    return simplified;
  };

  // Always extract and show steps
  const originalGenerateAnswer = window.generateAnswer;
  if (originalGenerateAnswer) {
    window.generateAnswer = function() {
      originalGenerateAnswer();
      
      // Extract steps after generation
      setTimeout(() => {
        const output = document.getElementById('output');
        if (output && output.innerText) {
          const text = output.innerText;
          
          // Create step-by-step breakdown
          const steps = extractDetailedSteps(text);
          displaySteps(steps);
        }
      }, 1600);
    };
  }

  function extractDetailedSteps(text) {
    // Look for numbered steps or create them
    const stepRegex = /(?:Step \d+:|^\d+[\.\)])\s*(.+?)(?=(?:Step \d+:|^\d+[\.\)])|$)/gis;
    let matches = text.match(stepRegex);
    
    if (!matches || matches.length === 0) {
      // Create artificial steps from paragraphs
      const paragraphs = text.split('\n\n').filter(p => p.trim().length > 20);
      matches = paragraphs.slice(0, 5).map((p, i) => `Step ${i + 1}: ${p.substring(0, 200)}`);
    }
    
    return matches.map(step => step.trim());
  }

  function displaySteps(steps) {
    const stepsList = document.getElementById('steps-list');
    if (!stepsList || steps.length === 0) return;
    
    stepsList.innerHTML = '';
    steps.forEach((step, index) => {
      const li = document.createElement('li');
      li.innerHTML = `<strong>Step ${index + 1}:</strong> ${escapeHtml(step.replace(/^Step \d+:\s*/i, ''))}`;
      stepsList.appendChild(li);
    });
    
    announce(`${steps.length} steps created to help you understand`);
  }

  window.showFullGlossary = function() {
    announce('Opening full programming glossary');
    alert('Full glossary would open here with simple explanations of all programming terms.');
  };

  console.log('Cognitive/Beginner mode script loaded');
})();