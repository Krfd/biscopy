// document.addEventListener("DOMContentLoaded", () => {
//   // Get the counter element
//   const counterElement = document.getElementById("processing");

//   // Function to animate the counter
//   function animateCounter() {
//     let count = 0;
//     const target = parseInt(counterElement.textContent) || 100; // You can set this to the desired count

//     // Increase the count over time
//     const interval = setInterval(() => {
//       if (count < target) {
//         count++;
//         counterElement.textContent = count; // Update the counter's text
//       } else {
//         clearInterval(interval);
//       }
//     }, 100); // You can adjust the speed by changing this value
//   }

//   // Set up the Intersection Observer
//   const observer = new IntersectionObserver(
//     (entries, observer) => {
//       entries.forEach((entry) => {
//         if (entry.isIntersecting) {
//           animateCounter();
//           observer.disconnect(); // Once the counter is triggered, stop observing
//         }
//       });
//     },
//     {
//       threshold: 0.5, // The counter will trigger when 50% of the section is in view
//     }
//   );

//   // Start observing the counter section after DOMContentLoaded
//   const counterSection = document.getElementById("processing-section");

//   if (counterSection) {
//     observer.observe(counterSection);
//   } else {
//     console.error("Element with id 'counter-section' not found!");
//   }
// });

document.addEventListener("DOMContentLoaded", () => {
  // Function to animate the counter for each element
  function animateCounter(counterElement) {
    let count = 0;
    const target = parseInt(counterElement.textContent) || count; // Set target to current textContent or default to 100

    // Increase the count over time
    const interval = setInterval(() => {
      if (count < target) {
        count++;
        counterElement.textContent = count; // Update the counter's text
      } else {
        clearInterval(interval);
      }
    }, 50); // You can adjust the speed by changing this value
  }

  // Set up the Intersection Observer
  const observer = new IntersectionObserver(
    (entries, observer) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          const counterElement = entry.target; // Get the element that is in view
          animateCounter(counterElement); // Trigger animation for that specific element
          observer.unobserve(counterElement); // Stop observing once the counter is triggered
        }
      });
    },
    {
      threshold: 0.5, // The counter will trigger when 50% of the section is in view
    }
  );

  // Get all elements with class "counter" (or any other common class you assign)
  const counterElements = document.querySelectorAll(".counter");

  // Start observing each counter element
  counterElements.forEach((counterElement) => {
    observer.observe(counterElement); // Start observing each element
  });
});
