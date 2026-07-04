//function for typewriter effect

document.addEventListener('DOMContentLoaded', function () {
    const phrases = [
        "ask your questions.",
        "share your knowledge.",
        "learn from experts.",
        "build your reputation."
    ];

    const typeWriterElement = document.getElementById('typewriter');

    // Only run if the element exists on the page
    if (typeWriterElement) {
        let phraseIndex = 0;
        let charIndex = 0;
        let isDeleting = false;
        let typingDelay = 100;

        function type() {
            const currentPhrase = phrases[phraseIndex];

            if (isDeleting) {
                typeWriterElement.textContent = currentPhrase.substring(0, charIndex - 1);
                charIndex--;
                typingDelay = 50; // delete faster
            } else {
                typeWriterElement.textContent = currentPhrase.substring(0, charIndex + 1);
                charIndex++;
                typingDelay = 100; // type slower
            }

            if (!isDeleting && charIndex === currentPhrase.length) {
                isDeleting = true;
                typingDelay = 1500; // pause at the end of the phrase
            } else if (isDeleting && charIndex === 0) {
                isDeleting = false;
                phraseIndex = (phraseIndex + 1) % phrases.length;
                typingDelay = 500; // pause before typing next phrase
            }

            setTimeout(type, typingDelay);
        }

        // Start the effect
        setTimeout(type, 500);
    }
});
