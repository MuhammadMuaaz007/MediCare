/* ==========================================
   NOTIFICATION SYSTEM - JAVASCRIPT
   This script handles browser notifications
   and sound alerts for medicine reminders
   ========================================== */

// Global variable to store notification interval
let notificationInterval = null;

// Request notification permission
function requestNotificationPermission() {
  const statusElement = document.getElementById("notification-status-text");

  if (!statusElement) {
    console.error("Notification status element not found!");
    return;
  }

  console.log("requestNotificationPermission called");

  if ("Notification" in window) {
    console.log(
      "Notification API available. Current permission:",
      Notification.permission,
    );

    if (Notification.permission === "granted") {
      statusElement.textContent = "✓ Notifications are enabled";
      statusElement.style.display = "block";
      console.log("Notifications already granted");
      startNotificationCheck();
    } else if (Notification.permission === "denied") {
      statusElement.textContent =
        "✗ Notifications are blocked. Please enable them in browser settings.";
      statusElement.style.display = "block";
      console.log("Notifications denied by user");
    } else {
      statusElement.textContent = "⏳ Requesting notification permission...";
      statusElement.style.display = "block";

      Notification.requestPermission()
        .then(function (permission) {
          console.log("Permission response:", permission);
          if (permission === "granted") {
            statusElement.textContent = "✓ Notifications are enabled";
            startNotificationCheck();
          } else {
            statusElement.textContent =
              "✗ Notifications were blocked. Please try again.";
          }
        })
        .catch(function (error) {
          console.error("Error requesting permission:", error);
          statusElement.textContent = "✗ Error requesting permissions";
        });
    }
  } else {
    statusElement.textContent = "✗ Your browser does not support notifications";
    statusElement.style.display = "block";
    console.error("Notification API not available in this browser");
  }
}

// Start checking medicines every minute
function startNotificationCheck() {
  // Clear any existing interval
  if (notificationInterval) {
    clearInterval(notificationInterval);
  }

  console.log("Starting medicine time checks (every 60 seconds)");

  // Check immediately
  checkMedicineTime();

  // Then check every minute (60000 milliseconds)
  notificationInterval = setInterval(checkMedicineTime, 60000);
  console.log("Notification interval set. Next check in 60 seconds.");
}

// Check if current time matches any medicine time
function checkMedicineTime() {
  if (!medicinesData || medicinesData.length === 0) {
    console.warn("No medicines data available or list is empty");
    return;
  }

  // Get current time in HH:MM format
  const now = new Date();
  const currentTime =
    String(now.getHours()).padStart(2, "0") +
    ":" +
    String(now.getMinutes()).padStart(2, "0");

  console.log("Checking medicines at:", currentTime);
  console.log("Medicines to check:", medicinesData);

  // Check each medicine
  medicinesData.forEach(function (medicine) {
    // Extract HH:MM from medicine time (first 5 characters)
    // Handles both "10:53:00" and "10:53" formats
    const medicineTimeHM = medicine.time.substring(0, 5);

    console.log(
      "Comparing: medicine time (" +
        medicineTimeHM +
        ") vs current time (" +
        currentTime +
        ")",
    );
    // Only trigger if time matches
    if (medicineTimeHM === currentTime) {
      console.log("Match found! Triggering alert for:", medicine.medicine_name);
      triggerMedicineAlert(medicine);
    }
  });
}

// Trigger notification and sound alert
function triggerMedicineAlert(medicine) {
  // Create notification message
  const message = "Time to take " + medicine.medicine_name;
  const options = {
    icon: 'data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="50" fill="%23667eea"/><text x="50" y="60" font-size="60" fill="white" text-anchor="middle" font-weight="bold">💊</text></svg>',
    badge:
      'data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="50" fill="%23667eea"/></svg>',
    tag: "medicine-reminder-" + medicine.id,
    requireInteraction: true,
  };

  // Show browser notification
  if ("Notification" in window && Notification.permission === "granted") {
    new Notification(message, options);
  }

  // Play sound alert
  playAudioAlert();

  // Log to console for debugging
  console.log(
    "Medicine Alert:",
    message,
    "at",
    new Date().toLocaleTimeString(),
  );
}

// Play audio alert sound
function playAudioAlert() {
  // Create a simple beep using Web Audio API
  try {
    const audioContext = new (
      window.AudioContext || window.webkitAudioContext
    )();
    const oscillator = audioContext.createOscillator();
    const gainNode = audioContext.createGain();

    oscillator.connect(gainNode);
    gainNode.connect(audioContext.destination);

    // Set sound parameters
    oscillator.frequency.value = 800; // Frequency in Hz
    oscillator.type = "sine";

    gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
    gainNode.gain.exponentialRampToValueAtTime(
      0.01,
      audioContext.currentTime + 0.5,
    );

    oscillator.start(audioContext.currentTime);
    oscillator.stop(audioContext.currentTime + 0.5);

    // Play sound 3 times (with gap)
    setTimeout(() => playBeep(audioContext), 600);
    setTimeout(() => playBeep(audioContext), 1200);
  } catch (e) {
    console.log("Audio context not available, using fallback");
    // Fallback: use HTML5 Audio if available
    playFallbackSound();
  }
}

// Helper function to play individual beep
function playBeep(audioContext) {
  const oscillator = audioContext.createOscillator();
  const gainNode = audioContext.createGain();

  oscillator.connect(gainNode);
  gainNode.connect(audioContext.destination);

  oscillator.frequency.value = 800;
  oscillator.type = "sine";

  gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
  gainNode.gain.exponentialRampToValueAtTime(
    0.01,
    audioContext.currentTime + 0.5,
  );

  oscillator.start(audioContext.currentTime);
  oscillator.stop(audioContext.currentTime + 0.5);
}

// Fallback sound using HTML5 Audio
function playFallbackSound() {
  // Create a simple beep-like sound
  const audioElement = document.createElement("audio");
  audioElement.type = "audio/wav";

  // Generate a simple WAV file (beep) in data URI format
  const beepDataUrl =
    "data:audio/wav;base64,UklGRiYAAABXQVZFZm10IBAAAAABAAEAQB8AAAB9AAACABAAZGF0YQIAAAAA";

  audioElement.src = beepDataUrl;
  audioElement.play().catch((err) => console.log("Could not play sound:", err));
}

// DOM Ready - Add event listener to button
document.addEventListener("DOMContentLoaded", function () {
  console.log("DOMContentLoaded - Initializing notifications");

  const enableBtn = document.getElementById("enable-notifications-btn");
  const statusElement = document.getElementById("notification-status-text");

  if (!enableBtn) {
    console.error("Enable notifications button not found");
    return;
  }

  console.log("Button found, attaching click listener");
  enableBtn.addEventListener("click", function () {
    console.log("Enable button clicked");
    requestNotificationPermission();
  });

  // Auto-check if notifications already enabled on page load
  if ("Notification" in window && Notification.permission === "granted") {
    console.log("Notifications already granted on page load");
    if (statusElement) {
      statusElement.textContent = "✓ Notifications are enabled";
      statusElement.style.display = "block";
    }
    startNotificationCheck();
  } else if ("Notification" in window && Notification.permission === "denied") {
    console.log("Notifications blocked by user");
    if (statusElement) {
      statusElement.textContent =
        "✗ Notifications are blocked. Click button to enable.";
      statusElement.style.display = "block";
    }
  }
});

// Keep checking medicines even if tab is not active
document.addEventListener("visibilitychange", function () {
  if (!document.hidden && notificationInterval === null) {
    startNotificationCheck();
  }
});

// TEST FUNCTION - Manually trigger a notification (for debugging)
function testNotification() {
  console.log("TEST: Triggering test notification");
  const testMedicine = {
    id: 999,
    medicine_name: "TEST MEDICINE",
    time: "test",
  };
  triggerMedicineAlert(testMedicine);
}

// Make test function available in browser console
window.testNotification = testNotification;
