/**
 * Snowflake Cursor Effect for MarketPlace
 * Based on https://github.com/tholman/90s-cursor-effects
 */

// Global object to handle the cursor effect
window.SnowflakeCursor = {
  active: false,
  particles: [],
  possibleEmoji: ["❄️"],
  lastEmitTime: 0,
  emitInterval: 50, // Only emit a particle every 50ms
  maxParticles: 100, // Maximum number of particles to prevent performance issues
  
  // Initialize the cursor effect
  init: function() {
    // Auto-start by default (changed from false to true)
    this.active = true;
    
    // Add keyboard listener for ESC key
    document.addEventListener("keydown", this.handleKeyDown);
    
    // Add event listeners since we're active by default
    document.addEventListener("mousemove", this.handleMouseMove);
    document.addEventListener("touchmove", this.handleTouchMove);
    document.addEventListener("touchstart", this.handleTouchMove);
    
    // Start animation loop since we're active by default
    this.animationFrame = requestAnimationFrame(this.updateParticles.bind(this));
    
    console.log("Snowflake cursor effect started by default");
  },
  
  // Start the cursor effect
  start: function() {
    if (this.active) return;
    
    this.active = true;
    // Add event listeners
    document.addEventListener("mousemove", this.handleMouseMove);
    document.addEventListener("touchmove", this.handleTouchMove);
    document.addEventListener("touchstart", this.handleTouchMove);
    
    // Start animation loop
    this.animationFrame = requestAnimationFrame(this.updateParticles.bind(this));
    
    console.log("Snowflake cursor effect started");
  },
  
  // Stop the cursor effect
  stop: function() {
    if (!this.active) return;
    
    this.active = false;
    // Remove event listeners
    document.removeEventListener("mousemove", this.handleMouseMove);
    document.removeEventListener("touchmove", this.handleTouchMove);
    document.removeEventListener("touchstart", this.handleTouchMove);
    
    // Stop animation
    if (this.animationFrame) {
      cancelAnimationFrame(this.animationFrame);
      this.animationFrame = null;
    }
    
    // Remove particles
    this.particles.forEach(particle => {
      if (particle.element && particle.element.parentNode) {
        particle.element.parentNode.removeChild(particle.element);
      }
    });
    this.particles = [];
    
    console.log("Snowflake cursor effect stopped");
  },
  
  // Handle mouse movement
  handleMouseMove: function(e) {
    if (!window.SnowflakeCursor.active) return;
    
    const now = Date.now();
    // Throttle particle emission
    if (now - window.SnowflakeCursor.lastEmitTime > window.SnowflakeCursor.emitInterval) {
      window.SnowflakeCursor.lastEmitTime = now;
      window.SnowflakeCursor.addParticle(e.clientX, e.clientY);
    }
  },
  
  // Handle touch movement
  handleTouchMove: function(e) {
    if (!window.SnowflakeCursor.active) return;
    
    const now = Date.now();
    // Throttle particle emission
    if (now - window.SnowflakeCursor.lastEmitTime > window.SnowflakeCursor.emitInterval) {
      window.SnowflakeCursor.lastEmitTime = now;
      
      if (e.touches.length > 0) {
        // Just use the first touch to prevent too many particles
        window.SnowflakeCursor.addParticle(e.touches[0].clientX, e.touches[0].clientY);
      }
    }
    // Don't prevent default or it will block scrolling
  },
  
  // Handle keyboard events
  handleKeyDown: function(e) {
    // If Escape key is pressed, disable the effect
    if (e.key === "Escape" && window.SnowflakeCursor.active) {
      // Find the toggle button and click it to disable the effect
      const toggleButton = document.getElementById("toggleCursorEffect");
      if (toggleButton) {
        toggleButton.click();
      } else {
        window.SnowflakeCursor.stop();
      }
    }
  },
  
  // Add a new snowflake particle
  addParticle: function(x, y) {
    // Limit the number of particles
    if (this.particles.length >= this.maxParticles) {
      // Remove the oldest particle
      const oldParticle = this.particles.shift();
      if (oldParticle.element && oldParticle.element.parentNode) {
        oldParticle.element.parentNode.removeChild(oldParticle.element);
      }
    }

    const emoji = this.possibleEmoji[Math.floor(Math.random() * this.possibleEmoji.length)];
    
    // Create the element
    const element = document.createElement("span");
    element.className = "cursor-effect-particle";
    element.innerHTML = emoji;
    element.style.position = "absolute";
    element.style.display = "block";
    element.style.pointerEvents = "none";
    element.style.zIndex = "10000000";
    element.style.fontSize = "16px";
    element.style.willChange = "transform";
    element.style.left = "0";
    element.style.top = "0";
    
    document.body.appendChild(element);
    
    // Create the particle
    const particle = {
      element: element,
      position: { x: x, y: y },
      velocity: {
        x: (Math.random() < 0.5 ? -1 : 1) * (Math.random() / 2),
        y: 1 + Math.random()
      },
      lifeSpan: 120 + Math.floor(Math.random() * 60)
    };
    
    this.particles.push(particle);
    this.updateParticlePosition(particle);
  },
  
  // Update a particle's position and appearance
  updateParticlePosition: function(particle) {
    // Update position
    particle.position.x += particle.velocity.x;
    particle.position.y += particle.velocity.y;
    
    // Add some randomness to movement
    particle.velocity.x += (Math.random() < 0.5 ? -1 : 1) * 2 / 75;
    particle.velocity.y -= Math.random() / 400;
    
    // Decrease lifespan
    particle.lifeSpan--;
    
    // Apply transform
    const scale = particle.lifeSpan / 180;
    const rotate = 2 * particle.lifeSpan;
    
    particle.element.style.transform = 
      `translate3d(${particle.position.x}px, ${particle.position.y}px, 0) scale(${scale}) rotate(${rotate}deg)`;
  },
  
  // Update all particles
  updateParticles: function() {
    if (!window.SnowflakeCursor.active) return;
    
    // Update existing particles
    for (let i = 0; i < window.SnowflakeCursor.particles.length; i++) {
      window.SnowflakeCursor.updateParticlePosition(window.SnowflakeCursor.particles[i]);
    }
    
    // Remove dead particles
    for (let i = window.SnowflakeCursor.particles.length - 1; i >= 0; i--) {
      if (window.SnowflakeCursor.particles[i].lifeSpan < 0) {
        const particle = window.SnowflakeCursor.particles[i];
        if (particle.element && particle.element.parentNode) {
          particle.element.parentNode.removeChild(particle.element);
        }
        window.SnowflakeCursor.particles.splice(i, 1);
      }
    }
    
    // Continue animation loop
    window.SnowflakeCursor.animationFrame = requestAnimationFrame(window.SnowflakeCursor.updateParticles);
  }
};

// Initialize the cursor effect when the page loads
document.addEventListener("DOMContentLoaded", function() {
  window.SnowflakeCursor.init();
}); 