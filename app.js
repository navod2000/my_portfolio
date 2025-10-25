document.addEventListener("DOMContentLoaded", () => {
	const hamburger = document.querySelector(".header .nav-bar .nav-list .hamburger");
	const mobile_menu = document.querySelector(".header .nav-bar .nav-list ul");
	const menu_items = document.querySelectorAll(".header .nav-bar .nav-list ul li a");
	const header = document.querySelector(".header.container");
  
	if (hamburger && mobile_menu) {
	  hamburger.addEventListener("click", () => {
		hamburger.classList.toggle("active");
		mobile_menu.classList.toggle("active");
	  });
  
	  menu_items.forEach((item) => {
		item.addEventListener("click", () => {
		  if (hamburger.classList.contains("active")) {
			hamburger.classList.remove("active");
			mobile_menu.classList.remove("active");
		  }
		});
	  });
	}
  
	document.addEventListener("scroll", () => {
	  if (header) {
		let scroll_position = window.scrollY;
		header.style.backgroundColor = scroll_position > 250 ? "#29323c" : "transparent";
	  }
	});
  });
  