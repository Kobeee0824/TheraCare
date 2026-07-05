<!-- Chat icon and bubble bottom left -->
<div id="chat-icon" class="fixed flex items-center transition-opacity duration-300 cursor-move chat-icon-container" style="bottom: 16px; left: 16px; z-index: 1000;">
  <lord-icon
    src="https://cdn.lordicon.com/ojnjgkun.json"
    trigger="hover"
    colors="primary:#000000"
    class="chat-icon-avatar"
    style="width: 50px; height: 50px; pointer-events: none;">
  </lord-icon>
  
  <!-- Chat bubble (can appear on left or right) -->
  <div id="chat-bubble" class="chat-bubble border border-gray-400 rounded-full px-3 py-1 text-xs text-gray-700 bg-white cursor-pointer transition-all duration-300 chat-bubble-hidden bubble-right" style="min-width: 130px;">
    How can I help you today?
  </div>
</div>

<!-- FAQ-style Chat Box -->
<div id="chat-box" class="fixed bottom-4 left-4 w-72 p-4 bg-white border border-gray-400 rounded-lg shadow-lg hidden transition-all duration-300 z-50">
  <div class="flex justify-between items-center mb-2">
    <h3 class="text-lg font-semibold">FAQs</h3>
    <button id="close-chat" class="text-gray-500 text-xl leading-none">&times;</button>
  </div>

  <div id="faq-list" class="space-y-2 mb-3">
    <button class="faq-question text-left w-full bg-gray-100 p-2 rounded hover:bg-blue-100" data-question="stress">What is Stress?</button>
    <button class="faq-question text-left w-full bg-gray-100 p-2 rounded hover:bg-blue-100" data-question="anxiety">How can I manage anxiety?</button>
    <button class="faq-question text-left w-full bg-gray-100 p-2 rounded hover:bg-blue-100" data-question="location">Where can I find the Guidance Office?</button>
    <button class="faq-question text-left w-full bg-gray-100 p-2 rounded hover:bg-blue-100" data-question="hours">What time does the Guidance Office open?</button>
  </div>

  <div id="faq-answer" class="text-sm text-gray-700 bg-gray-50 p-3 rounded border border-gray-200 hidden">
    <div id="answer-content"></div>
    <button id="back-to-questions" class="mt-3 text-blue-600 underline text-xs hover:text-blue-800">← Back to questions</button>
  </div>
</div>

<style>
#chat-icon {
  user-select: none;
  -webkit-user-select: none;
  -moz-user-select: none;
  -ms-user-select: none;
}

.chat-icon-container {
  position: fixed;
  display: flex;
  align-items: center;
  gap: 0;
}

.chat-icon-avatar {
  width: 50px;
  height: 50px;
  flex-shrink: 0;
}

#chat-icon.dragging {
  transition: none !important;
  cursor: grabbing !important;
}

#chat-icon.dragging #chat-bubble {
  pointer-events: none;
}

#chat-bubble {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  transition: background-color 0.3s, transform 0.2s ease, opacity 0.3s ease, visibility 0.3s ease, left 0.2s ease, right 0.2s ease;
  cursor: pointer;
  user-select: none;
  -webkit-user-select: none;
}

/* Hide bubble by default - slide it and make it invisible */
.chat-bubble-hidden {
  opacity: 0;
  visibility: hidden;
  transform: translateY(-50%) translateX(-20px);
}

.chat-bubble {
  left: calc(100% + 8px);
  right: auto;
}

#chat-icon.bubble-left .chat-bubble {
  right: calc(100% + 8px);
  left: auto;
}

#chat-icon:not(.bubble-left):hover:not(.dragging) #chat-bubble,
#chat-icon:not(.bubble-left).bubble-visible:not(.dragging) #chat-bubble,
#chat-icon.bubble-left:hover:not(.dragging) #chat-bubble,
#chat-icon.bubble-left.bubble-visible:not(.dragging) #chat-bubble {
  opacity: 1;
  visibility: visible;
  transform: translateY(-50%) translateX(0);
}

#chat-bubble:hover {
  background-color: #e0f7fa;
  transform: translateX(0) scale(1.05);
}

#chat-box {
  width: 300px;
  max-height: 90vh;
  opacity: 0;
  visibility: hidden;
  transform: scale(0);
  transition: transform 0.3s ease, opacity 0.3s ease, visibility 0.3s ease;
  border-radius: 10px;
  z-index: 9999;
}

#chat-box.open {
  opacity: 1;
  visibility: visible;
  transform: scale(1);
}

#close-chat {
  background: none;
  border: none;
  cursor: pointer;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}

#faq-answer.fade-in {
  animation: fadeIn 0.3s ease;
}
</style>

<script>
// DOM references
const chatIcon = document.getElementById('chat-icon');
const chatBubble = document.getElementById('chat-bubble');
const chatBox = document.getElementById('chat-box');
const closeChatButton = document.getElementById('close-chat');
const faqAnswer = document.getElementById('faq-answer');
const faqList = document.getElementById('faq-list');
const answerContent = document.getElementById('answer-content');
const backToQuestionsBtn = document.getElementById('back-to-questions');

// Draggable functionality
(function() {
  let isDragging = false;
  let startX;
  let startY;
  let initialLeft;
  let initialBottom;
  let currentLeft = 16; // Default left position
  let currentBottom = 16; // Default bottom position
  let bubbleTimeout = null;
  
  // Function to hide bubble (accessible within this scope and globally)
  window.hideBubble = function() {
    chatIcon.classList.remove('bubble-visible');
    if (bubbleTimeout) {
      clearTimeout(bubbleTimeout);
      bubbleTimeout = null;
    }
  };
  
  // Function to update bubble position based on icon location
  function updateBubblePosition() {
    if (!chatIcon || !chatBubble) return;
    
    const rect = chatIcon.getBoundingClientRect();
    const iconRight = rect.right;
    const iconLeft = rect.left;
    const iconWidth = rect.width;
    const screenWidth = window.innerWidth;
    const spacing = 8;
    const edgePadding = 12;
    
    // Determine bubble width even when hidden
    let bubbleWidth = 130;
    const bubbleRect = chatBubble.getBoundingClientRect();
    if (bubbleRect.width > 0) {
      bubbleWidth = bubbleRect.width;
    } else {
      const computedMin = parseFloat(getComputedStyle(chatBubble).minWidth);
      if (!isNaN(computedMin)) bubbleWidth = computedMin;
    }
    
    const requiredWidth = bubbleWidth + spacing + edgePadding;
    const distanceRight = screenWidth - iconRight;
    const distanceLeft = iconLeft;
    const iconCenterX = iconLeft + iconWidth / 2;
    
    const nearRightEdge = distanceRight < requiredWidth;
    const iconInRightHalf = iconCenterX > screenWidth * 0.5;
    const iconVeryRight = iconCenterX > screenWidth * 0.4;
    
    const shouldFlipLeft = nearRightEdge || iconInRightHalf || iconVeryRight;
    
    if (shouldFlipLeft && distanceLeft > edgePadding) {
      chatIcon.classList.add('bubble-left');
    } else if (!shouldFlipLeft && distanceRight <= edgePadding && distanceLeft > distanceRight) {
      chatIcon.classList.add('bubble-left');
    } else {
      chatIcon.classList.remove('bubble-left');
    }
  }
  
  // Function to show bubble with auto-hide (accessible within this scope)
  function showBubble() {
    // ALWAYS update bubble position before showing - ensures correct side
    updateBubblePosition();
    chatIcon.classList.add('bubble-visible');
    // Clear any existing timeout
    if (bubbleTimeout) {
      clearTimeout(bubbleTimeout);
    }
    // Auto-hide after 5 seconds
    bubbleTimeout = setTimeout(() => {
      window.hideBubble();
    }, 5000);
  }

  // Load saved position from localStorage
  function loadPosition() {
    const savedPosition = localStorage.getItem('chatIconPosition');
    if (savedPosition) {
      const pos = JSON.parse(savedPosition);
      currentLeft = pos.left || 16;
      currentBottom = pos.bottom || 16;
      chatIcon.style.left = `${currentLeft}px`;
      chatIcon.style.bottom = `${currentBottom}px`;
    }
  }

  // Save position to localStorage
  function savePosition() {
    localStorage.setItem('chatIconPosition', JSON.stringify({
      left: currentLeft,
      bottom: currentBottom
    }));
  }

  // Get position within bounds
  function getBoundedPosition(left, bottom, isDragging = false) {
    const iconWidth = 50; // Fixed icon width (lord-icon is 50px)
    const iconHeight = 50; // Fixed icon height
    const edgeSpacing = 16; // Minimum spacing from screen edge
    
    // NO RESTRICTIONS based on bubble - bubble is flexible and adapts to icon position
    // Bubble will automatically appear on the opposite side when needed
    // Only restrict based on icon dimensions
    const maxLeft = window.innerWidth - iconWidth - edgeSpacing;
    const maxBottom = window.innerHeight - iconHeight;
    
    return {
      left: Math.max(edgeSpacing, Math.min(left, maxLeft)),
      bottom: Math.max(0, Math.min(bottom, maxBottom))
    };
  }

  // Mouse events (Desktop)
  chatIcon.addEventListener('mousedown', dragStart);
  document.addEventListener('mousemove', drag);
  document.addEventListener('mouseup', dragEnd);
  
  // Update bubble position on hover (desktop)
  chatIcon.addEventListener('mouseenter', function() {
    updateBubblePosition();
  });

  // Touch events (Mobile)
  let touchStartTime = 0;
  let touchMoved = false;
  let touchStartX = 0;
  let touchStartY = 0;
  let touchStartedOnIcon = false; // Track if touch started on icon
  
  // Toggle bubble on icon tap (if not dragging)
  chatIcon.addEventListener('touchstart', function(e) {
    // Don't handle if clicking on bubble
    if (e.target === chatBubble || chatBubble.contains(e.target)) {
      touchStartedOnIcon = false;
      return;
    }
    
    // Mark that touch started on icon
    touchStartedOnIcon = true;
    touchStartTime = Date.now();
    touchMoved = false;
    
    if (e.touches && e.touches.length > 0) {
      touchStartX = e.touches[0].clientX;
      touchStartY = e.touches[0].clientY;
    }
    
    // Don't call dragStart here - wait to see if it's a drag or tap
    // Just store initial position for potential drag
    const rect = chatIcon.getBoundingClientRect();
    initialLeft = rect.left;
    initialBottom = window.innerHeight - rect.bottom;
    
    if (e.touches && e.touches.length > 0) {
      startX = e.touches[0].clientX;
      startY = e.touches[0].clientY;
    }
  }, { passive: true }); // Changed to passive: true to allow scrolling
  
  document.addEventListener('touchmove', function(e) {
    // Only handle if touch started on icon
    if (!touchStartedOnIcon) {
      return; // Allow normal scrolling
    }
    
    if (e.touches && e.touches.length > 0) {
      const deltaX = Math.abs(e.touches[0].clientX - touchStartX);
      const deltaY = Math.abs(e.touches[0].clientY - touchStartY);
      
      // Consider it moved if moved more than 5px
      if (deltaX > 5 || deltaY > 5) {
        if (!touchMoved) {
          // First time detecting movement - start dragging
          touchMoved = true;
          isDragging = true;
          chatIcon.classList.add('dragging');
          // Hide bubble immediately when dragging starts
          window.hideBubble();
        }
      }
    }
    
    // Only prevent default and drag if we're actually dragging the icon
    if (touchMoved && isDragging) {
      e.preventDefault();
      e.stopPropagation();
      drag(e);
    }
  }, { passive: false });
  
  document.addEventListener('touchend', function(e) {
    // Only handle if touch started on icon
    if (!touchStartedOnIcon) {
      return; // Allow normal touch end behavior
    }
    
    const touchDuration = Date.now() - touchStartTime;
    
    // If it was a quick tap (not a drag), toggle bubble
    if (!touchMoved && touchDuration < 500) {
      // Toggle bubble: if visible, hide it; if hidden, show it
      if (chatIcon.classList.contains('bubble-visible')) {
        window.hideBubble();
      } else {
        showBubble();
      }
    } else if (touchMoved) {
      // Was a drag, ensure bubble is hidden
      window.hideBubble();
      dragEnd(e);
    } else {
      // Reset dragging state if it wasn't a drag
      isDragging = false;
      chatIcon.classList.remove('dragging');
    }
    
    // Reset tracking
    touchMoved = false;
    touchStartedOnIcon = false;
  }, { passive: true });
  
  // Keep bubble visible when touching it
  chatBubble.addEventListener('touchstart', function(e) {
    showBubble();
    e.stopPropagation();
  }, { passive: true });
  
  // Close bubble when tapping outside (on document)
  document.addEventListener('touchstart', function(e) {
      // If bubble is visible and user taps outside chat icon/bubble
      if (chatIcon.classList.contains('bubble-visible')) {
        if (!chatIcon.contains(e.target) && !chatBubble.contains(e.target) && !chatBox.contains(e.target)) {
          window.hideBubble();
        }
      }
      // Reset touch tracking if touch didn't start on icon
      if (!chatIcon.contains(e.target) && !chatBubble.contains(e.target)) {
        touchStartedOnIcon = false;
      }
  }, { passive: true });

  function dragStart(e) {
    // Don't start drag if clicking on the bubble
    if (e.target === chatBubble || chatBubble.contains(e.target)) {
      return;
    }

    const rect = chatIcon.getBoundingClientRect();
    initialLeft = rect.left;
    initialBottom = window.innerHeight - rect.bottom;

    if (e.type === "touchstart") {
      // Touch events are handled separately - don't set dragging here
      return;
    } else {
      // Mouse events - can set dragging immediately
      startX = e.clientX;
      startY = e.clientY;
      
      // Only start dragging if clicking on the icon itself, not the bubble
      const clickedElement = e.target;
      if (clickedElement === chatIcon || 
          (clickedElement.closest && clickedElement.closest('lord-icon')) ||
          (clickedElement.tagName === 'lord-icon')) {
        isDragging = true;
        chatIcon.classList.add('dragging');
        // Hide bubble when dragging starts
        window.hideBubble();
        if (e.preventDefault) {
          e.preventDefault();
        }
      }
    }
  }

  function drag(e) {
    if (!isDragging) return;

    e.preventDefault();

    let currentX, currentY;
    if (e.type === "touchmove") {
      currentX = e.touches[0].clientX;
      currentY = e.touches[0].clientY;
    } else {
      currentX = e.clientX;
      currentY = e.clientY;
    }

    const deltaX = currentX - startX;
    const deltaY = startY - currentY; // Inverted because bottom increases upward

    const newLeft = initialLeft + deltaX;
    const newBottom = initialBottom + deltaY;

    // Apply bounds - pass isDragging flag so bubble width isn't considered during drag
    const bounded = getBoundedPosition(newLeft, newBottom, isDragging);
    currentLeft = bounded.left;
    currentBottom = bounded.bottom;

    chatIcon.style.left = `${currentLeft}px`;
    chatIcon.style.bottom = `${currentBottom}px`;
    
    // ALWAYS update bubble position during drag (even if not visible)
    // Use requestAnimationFrame to ensure position is calculated after style update
    requestAnimationFrame(() => {
      updateBubblePosition();
    });
    
    // Update chat box position if it's open
    if (!chatBox.classList.contains('hidden')) {
      updateChatBoxPosition();
    }
  }

  function dragEnd(e) {
    if (!isDragging) return;
    
    isDragging = false;
    chatIcon.classList.remove('dragging');
    
    // Save position
    savePosition();
    
    // Update chat box position
    if (!chatBox.classList.contains('hidden')) {
      updateChatBoxPosition();
    }
    
    // Ensure bubble stays hidden after drag
    window.hideBubble();
  }

  // Note: updateChatBoxPosition is defined globally below

  // Load saved position on page load
  loadPosition();
  
  // Update bubble position on load
  updateBubblePosition();
  
  // Update chat box position on window resize
  window.addEventListener('resize', () => {
    const bounded = getBoundedPosition(currentLeft, currentBottom, false);
    currentLeft = bounded.left;
    currentBottom = bounded.bottom;
    chatIcon.style.left = `${currentLeft}px`;
    chatIcon.style.bottom = `${currentBottom}px`;
    updateBubblePosition();
    if (!chatBox.classList.contains('hidden')) {
      updateChatBoxPosition();
    }
  });
})();

// FAQ Answers
const faqResponses = {
  stress: `
    <strong>What is Stress?</strong><br>
    Stress is a natural reaction to a challenge or demand. In short bursts, stress can be positive, such as when it helps you avoid danger or meet a deadline. However, long-term stress can harm your health.<br>
    <em>Source: World Health Organization</em><br>
    <a href="https://www.who.int/news-room/questions-and-answers/item/stress" class="text-blue-500 underline" target="_blank">Read more</a>
  `,
  anxiety: `
    <strong>Managing Anxiety</strong><br>
    Try deep breathing, mindfulness meditation, regular physical activity, or talking to a therapist. Limiting caffeine and practicing good sleep hygiene can also help.<br>
    <em>Source: American Psychological Association</em><br>
    <a href="https://www.apa.org/topics/anxiety" class="text-blue-500 underline" target="_blank">Read more</a>
  `,
  location: `
    <strong>Where can I find the Guidance Office?</strong><br>
    The Guidance Office is located at the first floor near the elevator.
  `,
  hours: `
    <strong>What time does the Guidance Office open?</strong><br>
    The Guidance Office is open from 8:00 am to 4:00 pm from Monday to Friday.
  `
};

// Function to update chat box position (accessible globally)
function updateChatBoxPosition() {
  if (!chatIcon || !chatBox) return;
  
  // Get icon position - temporarily show it if hidden to get accurate position
  const wasHidden = chatIcon.classList.contains('hidden');
  if (wasHidden) {
    chatIcon.classList.remove('hidden');
    // Force a reflow to ensure position is calculated
    void chatIcon.offsetHeight;
  }
  
  const rect = chatIcon.getBoundingClientRect();
  const iconWidth = rect.width;
  const iconHeight = rect.height;
  const boxWidth = 300; // Chat box width (w-72 = 288px, but using 300 for safety)
  const spacing = 10;
  
  // Calculate preferred position (to the right of icon)
  let boxLeft = rect.left + iconWidth + spacing;
  let boxBottom = window.innerHeight - rect.bottom;
  
  // If box would go off screen to the right, position it to the left of icon
  if (boxLeft + boxWidth > window.innerWidth - spacing) {
    boxLeft = rect.left - boxWidth - spacing;
    // If still off screen, position it at the edge
    if (boxLeft < spacing) {
      boxLeft = spacing;
    }
  }
  
  // Ensure box doesn't go off top
  const boxHeight = chatBox.offsetHeight || 400; // Estimate if not rendered
  const maxBottom = window.innerHeight - boxHeight - spacing;
  if (boxBottom > maxBottom) {
    boxBottom = maxBottom;
  }
  
  // Ensure minimum spacing from bottom
  boxBottom = Math.max(spacing, boxBottom);
  
  // Re-hide icon if it was hidden
  if (wasHidden) {
    chatIcon.classList.add('hidden');
  }
  
  // Apply positioning - remove conflicting Tailwind classes
  chatBox.style.position = 'fixed';
  chatBox.style.left = `${boxLeft}px`;
  chatBox.style.bottom = `${boxBottom}px`;
  chatBox.style.right = 'auto';
  chatBox.style.top = 'auto';
  chatBox.style.transform = 'none'; // Override any transforms
  chatBox.style.margin = '0'; // Remove any margins
}

// Function to open chat box
function openChatBox() {
  // Get icon position BEFORE hiding it
  const iconRect = chatIcon.getBoundingClientRect();
  const iconLeft = iconRect.left;
  const iconBottom = window.innerHeight - iconRect.bottom;
  const iconWidth = iconRect.width;
  const iconHeight = iconRect.height;
  
  // Hide icon and bubble
  chatIcon.classList.add('hidden');   // Hide entire chat icon (lord-icon + bubble)
  if (window.hideBubble) {
    window.hideBubble(); // Hide bubble
  }
  
  // Show chat box
  chatBox.classList.remove('hidden'); // Show chat box container
  
  // Calculate position based on stored icon position
  const boxWidth = 300;
  const spacing = 10;
  let boxLeft = iconLeft + iconWidth + spacing;
  let boxBottom = iconBottom;
  
  // If box would go off screen to the right, position it to the left of icon
  if (boxLeft + boxWidth > window.innerWidth - spacing) {
    boxLeft = iconLeft - boxWidth - spacing;
    // If still off screen, position it at the edge
    if (boxLeft < spacing) {
      boxLeft = spacing;
    }
  }
  
  // Ensure box doesn't go off top
  const boxHeight = 400; // Estimate
  const maxBottom = window.innerHeight - boxHeight - spacing;
  if (boxBottom > maxBottom) {
    boxBottom = maxBottom;
  }
  
  // Ensure minimum spacing from bottom
  boxBottom = Math.max(spacing, boxBottom);
  
  // Apply positioning immediately
  chatBox.style.position = 'fixed';
  chatBox.style.left = `${boxLeft}px`;
  chatBox.style.bottom = `${boxBottom}px`;
  chatBox.style.right = 'auto';
  chatBox.style.top = 'auto';
  chatBox.style.transform = 'none';
  chatBox.style.margin = '0';
  
  // Animate open
  requestAnimationFrame(() => {
    setTimeout(() => {
      chatBox.classList.add('open');    // Animate open
    }, 10);
  });
}

// Show chat box when clicking the bubble
chatBubble.addEventListener('click', (e) => {
  e.stopPropagation(); // Prevent drag from interfering
  e.preventDefault();
  openChatBox();
});

// Also handle touch events for mobile
chatBubble.addEventListener('touchend', (e) => {
  e.stopPropagation();
  e.preventDefault();
  openChatBox();
}, { passive: false });

// Close chat box and show bubble again
closeChatButton.addEventListener('click', () => {
  chatBox.classList.remove('open'); // Animate close
  setTimeout(() => {
    chatBox.classList.add('hidden'); // Hide chat box container
    chatIcon.classList.remove('hidden'); // Show chat icon again
    faqAnswer.classList.add('hidden');
    faqList.classList.remove('hidden');
    answerContent.innerHTML = '';
    // Don't auto-show bubble after closing chat box
    if (window.hideBubble) {
      window.hideBubble();
    }
  }, 300);
});

// Show FAQ answer when clicking a question
document.querySelectorAll('.faq-question').forEach(button => {
  button.addEventListener('click', () => {
    const question = button.getAttribute('data-question');
    if (faqResponses[question]) {
      faqList.classList.add('hidden');
      faqAnswer.classList.remove('hidden');
      answerContent.innerHTML = faqResponses[question];
      faqAnswer.classList.add('fade-in');
      setTimeout(() => faqAnswer.classList.remove('fade-in'), 300);
    }
  });
});

// Back button to show questions again
backToQuestionsBtn.addEventListener('click', () => {
  faqAnswer.classList.add('hidden');
  faqList.classList.remove('hidden');
  answerContent.innerHTML = '';
});
</script>
