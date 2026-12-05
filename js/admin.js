// Confirmação antes de excluir (formulários com data-confirmar)
document.querySelectorAll("form[data-confirmar]").forEach((form) => {
  form.addEventListener("submit", (e) => {
    if (!confirm(form.dataset.confirmar)) e.preventDefault();
  });
});

// Pré-visualização da imagem escolhida no formulário de notícia
document.querySelectorAll("input[type=file][data-preview]").forEach((input) => {
  const box = document.getElementById(input.dataset.preview);
  if (!box) return;
  const img = box.querySelector("img");

  input.addEventListener("change", () => {
    const arquivo = input.files[0];
    if (!arquivo) return;
    img.src = URL.createObjectURL(arquivo);
    box.classList.add("temImagem");
  });
});
