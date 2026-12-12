import { initializeApp } from "https://www.gstatic.com/firebasejs/13.4.0/firebase-app.js";
import {
    getAuth,
    GoogleAuthProvider,
    signInWithPopup,
    signOut
} from "https://www.gstatic.com/firebasejs/13.4.0/firebase-auth.js";

const firebaseConfig = {
    apiKey: "AIzaSyDjWF2B5Z3-L8ea-NN9yvn6shRVjLvgO6g",
    authDomain: "govicare-fbd9e.firebaseapp.com",
    projectId: "govicare-fbd9e",
    storageBucket: "govicare-fbd9e.firebasestorage.app",
    messagingSenderId: "767989717012",
    appId: "1:767989717012:web:039fde48baae27c865ef01",
    measurementId: "G-1GF9MXE0HH"
};

const app = initializeApp(firebaseConfig);
const auth = getAuth(app);
const googleProvider = new GoogleAuthProvider();
googleProvider.setCustomParameters({ prompt: "select_account" });

/**
 * Attach Google Sign-In handler to a button element.
 */
export function initGoogleAuthButton({ buttonId, messageId, rememberSelector = null }) {
    const button = document.getElementById(buttonId);
    const messageEl = document.getElementById(messageId);
    if (!button || !messageEl) return;

    button.addEventListener("click", async () => {
        button.disabled = true;
        messageEl.textContent = "Connecting to Google...";
        messageEl.style.color = "#555";

        try {
            const credential = await signInWithPopup(auth, googleProvider);
            const idToken = await credential.user.getIdToken();

            const rememberEl = rememberSelector ? document.querySelector(rememberSelector) : null;
            const remember = rememberEl && rememberEl.checked ? "1" : "0";

            const response = await fetch("firebase_login.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                credentials: "same-origin",
                body: JSON.stringify({ id_token: idToken, remember })
            });

            const result = await response.json();
            messageEl.textContent = result.message || "Authentication failed.";

            if (response.ok && result.success) {
                messageEl.style.color = "green";
                setTimeout(() => {
                    window.location.href = "index.php";
                }, 500);
            } else {
                messageEl.style.color = "red";
                button.disabled = false;
            }
        } catch (error) {
            console.error("Google Sign-In error:", error);

            if (error?.code === "auth/popup-closed-by-user") {
                messageEl.textContent = "Google sign-in was cancelled.";
            } else if (error?.code === "auth/popup-blocked") {
                messageEl.textContent = "Popup was blocked by the browser. Please allow popups and try again.";
            } else {
                messageEl.textContent = "Google sign-in failed. Please try again.";
            }
            messageEl.style.color = "red";
            button.disabled = false;
        }
    });
}

/**
 * Sign out from Firebase client session (best-effort).
 */
export async function firebaseSignOut() {
    try {
        await signOut(auth);
    } catch (error) {
        console.warn("Firebase sign-out error:", error);
    }
}
