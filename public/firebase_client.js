import { initializeApp } from "https://www.gstatic.com/firebasejs/13.4.0/firebase-app.js";
import {
    getAuth,
    GoogleAuthProvider,
    signInWithPopup,
    signInWithEmailAndPassword,
    createUserWithEmailAndPassword,
    updateProfile,
    setPersistence,
    browserLocalPersistence,
    browserSessionPersistence,
    onAuthStateChanged,
    signOut
} from "https://www.gstatic.com/firebasejs/13.4.0/firebase-auth.js";
import {
    getFirestore,
    doc,
    setDoc,
    collection,
    addDoc,
    getDocs,
    deleteDoc,
    query,
    orderBy,
    limit,
    serverTimestamp
} from "https://www.gstatic.com/firebasejs/13.4.0/firebase-firestore.js";

const firebaseConfig = {
    apiKey: "AIzaSyDjWF2B5Z3-L8ea-NN9yvn6shRVjLvgO6g",
    authDomain: "govicare-fbd9e.firebaseapp.com",
    projectId: "govicare-fbd9e",
    storageBucket: "govicare-fbd9e.firebasestorage.app",
    messagingSenderId: "767989717012",
    appId: "1:767989717012:web:039fde48baae27c865ef01",
    measurementId: "G-1GF9MXE0HH"
};

export const app = initializeApp(firebaseConfig);
export const auth = getAuth(app);
export const db = getFirestore(app);

const googleProvider = new GoogleAuthProvider();
googleProvider.setCustomParameters({ prompt: "select_account" });

export async function saveUserProfile(user, extra = {}) {
    if (!user) return;
    await setDoc(
        doc(db, "users", user.uid),
        {
            uid: user.uid,
            full_name: extra.full_name || user.displayName || "",
            email: user.email || "",
            phone: extra.phone || "",
            updated_at: serverTimestamp()
        },
        { merge: true }
    );
}

export async function loginWithGoogle(remember = true) {
    await setPersistence(
        auth,
        remember ? browserLocalPersistence : browserSessionPersistence
    );
    const cred = await signInWithPopup(auth, googleProvider);
    await saveUserProfile(cred.user);
    return cred.user;
}

export async function loginWithEmail(email, password, remember = false) {
    await setPersistence(
        auth,
        remember ? browserLocalPersistence : browserSessionPersistence
    );
    const cred = await signInWithEmailAndPassword(auth, email, password);
    return cred.user;
}

export async function registerWithEmail({ fullName, email, phone, password }) {
    const cred = await createUserWithEmailAndPassword(auth, email, password);
    if (fullName) {
        await updateProfile(cred.user, { displayName: fullName });
    }
    await saveUserProfile(cred.user, { full_name: fullName, phone });
    return cred.user;
}

export async function saveScanToFirestore(uid, scan) {
    return addDoc(collection(db, "users", uid, "scans"), {
        disease_name: scan.disease_name,
        confidence: scan.confidence,
        crop: scan.crop,
        description: scan.description,
        treatment: scan.treatment,
        prevention: scan.prevention,
        created_at: serverTimestamp(),
        created_at_iso: new Date().toISOString()
    });
}

export async function loadScansFromFirestore(uid) {
    const q = query(
        collection(db, "users", uid, "scans"),
        orderBy("created_at", "desc"),
        limit(30)
    );
    const snap = await getDocs(q);
    return snap.docs.map(d => ({ id: d.id, ...d.data() }));
}

export async function clearScansFromFirestore(uid) {
    const snap = await getDocs(collection(db, "users", uid, "scans"));
    await Promise.all(snap.docs.map(d => deleteDoc(d.ref)));
}

export { onAuthStateChanged, signOut };
