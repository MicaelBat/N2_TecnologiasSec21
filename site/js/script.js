document.addEventListener("DOMContentLoaded", () => {
  // ---- Menu responsivo (evento click + DOM) ----
  const menuBtn = document.getElementById("menuBtn");
  const menu = document.getElementById("menu");
  if (menuBtn && menu) {
    menuBtn.addEventListener("click", () => {
      const aberto = menu.classList.toggle("aberto");
      menuBtn.setAttribute("aria-expanded", aberto);
    });
  }

  // ---- Botão voltar ao topo ----
  const topoBtn = document.getElementById("topoBtn");
  if (topoBtn) {
    window.addEventListener("scroll", () => { topoBtn.hidden = window.scrollY < 300; });
    topoBtn.addEventListener("click", () => window.scrollTo({ top: 0, behavior: "smooth" }));
  }

  // ---- Quiz da Home ----
  const quiz = document.getElementById("quiz");
  if (quiz) {
    quiz.addEventListener("submit", (e) => {
      e.preventDefault();
      const msg = document.getElementById("quizMsg");
      const marcada = quiz.querySelector('input[name="resposta"]:checked');
      msg.className = "feedback";
      if (!marcada) { msg.textContent = "Escolha uma opção antes de responder."; msg.classList.add("erro-box"); return; }
      if (marcada.value === "iot") { msg.textContent = "Correto! É a Internet das Coisas (IoT)."; msg.classList.add("ok"); }
      else { msg.textContent = "Não foi dessa vez. Dica: leia a página sobre IoT e tente de novo."; msg.classList.add("erro-box"); }
    });
  }

  // ---- Formulário de contato: validação no cliente ----
  const form = document.getElementById("formContato");
  if (form) {
    const regras = {
      nome: (v) => v.trim().length >= 3 || "Informe seu nome (mínimo 3 caracteres).",
      email: (v) => /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v.trim()) || "Informe um e-mail válido.",
      tecnologia: (v) => v !== "" || "Selecione uma tecnologia.",
      mensagem: (v) => v.trim().length >= 10 || "A mensagem deve ter pelo menos 10 caracteres.",
    };

    const validar = (campo) => {
      const el = form.elements[campo];
      const r = regras[campo](el.value);
      const span = document.getElementById("erro-" + campo);
      span.textContent = r === true ? "" : r;
      el.classList.toggle("invalido", r !== true);
      return r === true;
    };

    Object.keys(regras).forEach((c) => {
      form.elements[c].addEventListener("blur", () => validar(c));
      form.elements[c].addEventListener("change", () => validar(c));
    });

    const msgArea = form.elements["mensagem"];
    const contador = document.getElementById("contador");
    msgArea.addEventListener("input", () => {
      contador.textContent = msgArea.value.length + " / 500 caracteres";
    });

    form.addEventListener("submit", (e) => {
      const msg = document.getElementById("msgForm");
      const todosValidos = Object.keys(regras).map(validar).every(Boolean);
      msg.className = "feedback";
      if (!todosValidos) {
        e.preventDefault();
        msg.textContent = "Corrija os campos destacados e tente novamente.";
        msg.classList.add("erro-box");
        const primeiro = form.querySelector(".invalido");
        if (primeiro) primeiro.focus();
      } else {
        msg.textContent = "Enviando...";
      }
    });
  }

  // ---- Filtro da tabela de mensagens ----
  const filtro = document.getElementById("filtro");
  const tabela = document.getElementById("tabela");
  if (filtro && tabela) {
    filtro.addEventListener("input", () => {
      const termo = filtro.value.toLowerCase();
      tabela.querySelectorAll("tbody tr").forEach((tr) => {
        tr.hidden = !tr.textContent.toLowerCase().includes(termo);
      });
    });
  }
});
