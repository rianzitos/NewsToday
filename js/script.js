// Elementos que fazem a transição (header fica fixo)
const transitionEls = () => [
  document.querySelector("main"),
  document.querySelector("footer"),
].filter(Boolean);

// Fade-in ao carregar a página
window.addEventListener("DOMContentLoaded", () => {
  transitionEls().forEach(el => el.classList.add("fade-in"));
});

// Ao voltar pelo botão "voltar" do navegador, mostra a página de novo
window.addEventListener("pageshow", (e) => {
  if (e.persisted) {
    transitionEls().forEach(el => {
      el.classList.remove("fade-out");
      el.classList.add("fade-in");
    });
  }
});

// Fade-out ao clicar em links internos
document.addEventListener("click", (e) => {
  const link = e.target.closest("a");

  if (!link) return;

  const href = link.getAttribute("href");

  // Ignora links externos, âncoras (#), sem href, nova aba e Ctrl/Cmd+clique
  if (
    !href ||
    href.startsWith("#") ||
    href.startsWith("http") ||
    href.startsWith("mailto") ||
    link.target === "_blank" ||
    e.ctrlKey || e.metaKey || e.shiftKey || e.button !== 0
  ) return;

  e.preventDefault();

  // Dispara o fade-out só no main e footer
  transitionEls().forEach(el => {
    el.classList.remove("fade-in");
    el.classList.add("fade-out");
  });

  // Navega após a transição terminar (300ms = duração do CSS)
  setTimeout(() => {
    window.location.href = href;
  }, 300);
});
