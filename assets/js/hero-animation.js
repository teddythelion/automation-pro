/**
 * Three.js Particle Star Animation - Sine/Cosine Wave Flow
 * Clean, mathematical, elegant - no tacky bursts
 */

(function() {
    'use strict';
    
    // Wait for DOM to be ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initHeroAnimation);
    } else {
        initHeroAnimation();
    }
    
    function initHeroAnimation() {
        const heroSection = document.querySelector('.hero-section');
        if (!heroSection) return;
        
        // Create canvas
        const canvas = document.createElement('canvas');
        canvas.id = 'hero-canvas';
        canvas.style.position = 'absolute';
        canvas.style.top = '0';
        canvas.style.left = '0';
        canvas.style.width = '100%';
        canvas.style.height = '100%';
        canvas.style.zIndex = '1';
        canvas.style.pointerEvents = 'none';
        
        // Make sure hero section is positioned
        heroSection.style.position = 'relative';
        
        // Insert canvas as first child (behind content)
        heroSection.insertBefore(canvas, heroSection.firstChild);
        
        // Ensure content is above canvas
        const heroContent = heroSection.querySelector('.hero-content');
        if (heroContent) {
            heroContent.style.position = 'relative';
            heroContent.style.zIndex = '10';
        }
        
        // Initialize Three.js
        const scene = new THREE.Scene();
        
        // Camera
        const camera = new THREE.PerspectiveCamera(
            90,
            heroSection.offsetWidth / heroSection.offsetHeight,
            0.1,
            1000
        );
        camera.position.z = 35;
        
        // Renderer
        const renderer = new THREE.WebGLRenderer({
            canvas: canvas,
            alpha: true,
            antialias: true
        });
        renderer.setSize(heroSection.offsetWidth, heroSection.offsetHeight);
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        
        // Create star shape geometry
        function createStarGeometry(size = 0.3) {
            const shape = new THREE.Shape();
            const outerRadius = size;
            const innerRadius = size * 0.4;
            const points = 5;
            
            for (let i = 0; i < points * 2; i++) {
                const angle = (i / (points * 2)) * Math.PI * 2 - Math.PI / 2;
                const radius = i % 2 === 0 ? outerRadius : innerRadius;
                const x = Math.cos(angle) * radius;
                const y = Math.sin(angle) * radius;
                
                if (i === 0) {
                    shape.moveTo(x, y);
                } else {
                    shape.lineTo(x, y);
                }
            }
            shape.closePath();
            
            const geometry = new THREE.ShapeGeometry(shape);
            return geometry;
        }
        
        // Particle system
        const particles = [];
        const particleCount = 120;
        
        // Color palette - predominantly blues with subtle gray accents
        const colors = [
            { color: 0x1877F2, weight: 4 },  // Facebook blue (most common)
            { color: 0x4a90f4, weight: 3 },  // Light blue
            { color: 0xcccccc, weight: 1 },  // Light gray (rare accent)
            { color: 0x8a8a8a, weight: 1 }   // Medium gray (rare accent)
        ];
        
        function getRandomColor() {
            const totalWeight = colors.reduce((sum, c) => sum + c.weight, 0);
            let random = Math.random() * totalWeight;
            
            for (let c of colors) {
                if (random < c.weight) return c.color;
                random -= c.weight;
            }
            return colors[0].color;
        }
        
        // Create particles
        for (let i = 0; i < particleCount; i++) {
            const size = Math.random() * 0.25 + 0.15;
            const geometry = createStarGeometry(size);
            
            const material = new THREE.MeshBasicMaterial({ 
                color: getRandomColor(),
                transparent: true,
                opacity: Math.random() * 0.4 + 0.3,
                side: THREE.DoubleSide
            });
            
            const particle = new THREE.Mesh(geometry, material);
            
            // Initial position
            const angle = (i / particleCount) * Math.PI * 2;
            const radius = 20 + Math.random() * 10;
            
            particle.position.x = Math.cos(angle) * radius;
            particle.position.y = Math.sin(angle) * radius;
            particle.position.z = (Math.random() - 0.5) * 20;
            
            // Wave properties - each particle has its own frequency
            particle.userData = {
                index: i,
                baseAngle: angle,
                baseRadius: radius,
                // Multiple wave frequencies for visual complexity
                waveFrequency1: 0.5 + Math.random() * 1.5,   // Primary wave
                waveFrequency2: 1.0 + Math.random() * 2.0,   // Secondary wave
                waveAmplitude1: 8 + Math.random() * 10,       // Primary amplitude
                waveAmplitude2: 4 + Math.random() * 8,       // Secondary amplitude
                phaseOffset: Math.random() * Math.PI * 2,    // Random starting phase
                originalOpacity: material.opacity,
                rotationSpeed: (Math.random() - 0.5) * 0.015
            };
            
            scene.add(particle);
            particles.push(particle);
        }
        
        // Animation state
        let time = 0;
        
        // Smooth easing function
        function easeInOutSine(t) {
            return -(Math.cos(Math.PI * t) - 1) / 2;
        }
        
        // Animation loop
        function animate() {
            requestAnimationFrame(animate);
            
            time += 0.016; // Time in seconds (~60fps)
            
            particles.forEach((particle) => {
                const data = particle.userData;
                const t = time * 0.5; // Global time scale
                
                // ═══════════════════════════════════════════════════════════
                // SINE/COSINE WAVE FLOW PATTERN
                // Particles flow in elegant mathematical wave patterns
                // ═══════════════════════════════════════════════════════════
                
                // Base position from index (spreads particles across wave)
                //const baseX = (data.index / particleCount) * 60 - 30;
                const baseX = (data.index / particleCount) * 130 - 60;  // Spread across full width
                // Primary sine wave (vertical oscillation)
                const wave1Y = Math.sin(baseX * 0.15 + t * data.waveFrequency1 + data.phaseOffset) * data.waveAmplitude1;
                
                // Secondary cosine wave (creates figure-8 patterns when combined)
                const wave2Y = Math.cos(baseX * 0.1 + t * data.waveFrequency2 + data.phaseOffset * 0.7) * data.waveAmplitude2;
                
                // Horizontal wave (adds lateral movement)
                const waveX = Math.cos(t * 0.8 + data.phaseOffset) * 3;
                
                // Depth wave (z-axis oscillation for 3D effect)
                const waveZ = Math.sin(t * 0.6 + data.index * 0.1) * 5;
                
                // Combine waves for final position
                particle.position.x = baseX + waveX;
                particle.position.y = wave1Y + wave2Y;
                particle.position.z = waveZ;
                
                // Opacity pulses gently with wave motion
                const opacityWave = Math.sin(t * 2 + data.phaseOffset) * 0.2 + 0.8;
                particle.material.opacity = data.originalOpacity * opacityWave;
                
                // Gentle rotation
                particle.rotation.z += data.rotationSpeed;
            });
            
            // Subtle camera movement enhances wave perception
            camera.position.x = Math.sin(time * 0.1) * 2;
            camera.position.y = Math.cos(time * 0.08) * 1.5;
            camera.lookAt(scene.position);
            
            renderer.render(scene, camera);
        }
        
        animate();
        
        // Handle window resize
        window.addEventListener('resize', function() {
            const width = heroSection.offsetWidth;
            const height = heroSection.offsetHeight;
            
            camera.aspect = width / height;
            camera.updateProjectionMatrix();
            
            renderer.setSize(width, height);
        });
        
        // Performance: Pause when not visible
        let isAnimating = true;
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !isAnimating) {
                    isAnimating = true;
                    animate();
                } else if (!entry.isIntersecting) {
                    isAnimating = false;
                }
            });
        });
        
        observer.observe(heroSection);
    }
    
})();
