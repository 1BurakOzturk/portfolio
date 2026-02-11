<?php include "inc/config.php"; ?>
<?php include "inc/header.php"; ?>

<div id="page" class="page"></div>
    <main class="hero-wrap">
        
        <section class="hero contact-section">
            
            <div class="contact-container">
                
                <div class="contact-info">
                   <h1 class="hero-title"
                        data-en="Let's build something meaningful."
                        data-tr="Anlamlı bir şeyler inşa edelim.">
                        Let's build something meaningful.
                    </h1>
                    <p class="hero-desc" style="margin-top:20px; color:var(--soft); line-height:1.6;"
                        data-en="I'm always open to discussing new projects, creative ideas or opportunities to be part of your visions."
                        data-tr="Yeni projeleri, yaratıcı fikirleri veya vizyonunuzun bir parçası olma fırsatlarını konuşmaya her zaman açığım.">
                        I'm always open to discussing new projects, creative ideas or opportunities to be part of your visions.
                    </p>

                    <div class="social-links">
                        <a href="mailto:hello@burakozturk.com" class="social-btn">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                            Email Me
                        </a>
                        <a href="#" target="_blank" class="social-btn">
                             <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg>
                            LinkedIn
                        </a>
                    </div>
                </div>

                <div class="contact-form-wrap">
                    <form action="#" method="POST" onsubmit="event.preventDefault(); alert('This is a demo form. No backend attached yet.');">
                        
                        <label class="contact-label" data-en="Name" data-tr="İsim">Name</label>
                        <input type="text" class="contact-input" placeholder="John Doe" data-en="John Doe" data-tr="Ad Soyad" required>

                        <label class="contact-label" data-en="Email" data-tr="E-posta">Email</label>
                        <input type="email" class="contact-input" placeholder="john@example.com" data-en="john@example.com" data-tr="ornek@eposta.com" required>

                        <label class="contact-label" data-en="Message" data-tr="Mesaj">Message</label>
                        <textarea class="contact-textarea" placeholder="Tell me about your project..." data-en="Tell me about your project..." data-tr="Projenizden bahsedin..." required></textarea>

                        <button type="submit" class="btn primary" style="width:100%; border:none; cursor:pointer;"
                            data-en="Send Message" data-tr="Mesaj Gönder">
                            Send Message
                        </button>

                    </form>
                </div>

            </div>

        </section>

    </main>

<?php include "inc/footer.php"; ?>
