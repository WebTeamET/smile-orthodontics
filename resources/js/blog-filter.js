/**
 * Blog category filter 
 */
export default function initBlogFilters() {
  const filters = [...document.querySelectorAll("[data-blog-filter]")];
  if (!filters.length) return;

  document.addEventListener("click", (event) => {
    filters.forEach((filter) => {
      if (filter.open && !filter.contains(event.target)) filter.open = false;
    });
  });

  document.addEventListener("keydown", (event) => {
    if (event.key !== "Escape") return;

    filters.forEach((filter) => {
      if (!filter.open) return;
      const hadFocus = filter.contains(document.activeElement);
      filter.open = false;
      if (hadFocus) filter.querySelector("summary")?.focus();
    });
  });

  filters.forEach((filter) => {
    filter.addEventListener("focusout", (event) => {
      if (filter.open && event.relatedTarget && !filter.contains(event.relatedTarget)) {
        filter.open = false;
      }
    });
  });
}
