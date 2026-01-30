let currentPage = 'general';

function init() {
    lucide.createIcons();

    // Navbar scroll effect
    window.addEventListener('scroll', () => {
        const nav = document.getElementById('navbar');
        if (window.scrollY > 50) {
            nav.classList.add('bg-zinc-950/90', 'backdrop-blur-md', 'py-4', 'shadow-xl');
            nav.classList.remove('bg-transparent', 'bg-zinc-950/0', 'py-6');
        } else {
            nav.classList.remove('bg-zinc-950/90', 'backdrop-blur-md', 'py-4', 'shadow-xl');
            nav.classList.add('bg-transparent', 'py-6');
        }
    });



    // Scroll Spy for Nav Links
    const sections = document.querySelectorAll('section');
    const navLinks = document.querySelectorAll('.nav-link');

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const id = entry.target.getAttribute('id');
                navLinks.forEach(link => {
                    link.classList.remove('text-amber-500');
                    link.classList.add('text-gray-300');
                    if (link.getAttribute('href') === `#${id}`) {
                        link.classList.remove('text-gray-300');
                        link.classList.add('text-amber-500');
                    }
                });
            }
        });
    }, {
        threshold: 0.3 // Trigger when 30% of the section is visible
    });

    sections.forEach(section => {
        observer.observe(section);

    });
}



function toggleMobileMenu() {
    const menu = document.getElementById('mobile-menu');
    menu.classList.toggle('hidden');
}

// Lightbox functions (kept for compatibility if needed mostly for service details pages)
function openLightbox(url, cat, title) {
    const lb = document.getElementById('lightbox');
    if (lb) {
        document.getElementById('lightbox-img').src = url;
        document.getElementById('lightbox-cat').innerText = cat;
        document.getElementById('lightbox-title').innerText = title;
        lb.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
}

function closeLightbox() {
    const lb = document.getElementById('lightbox');
    if (lb) {
        lb.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
}

window.onload = init;
