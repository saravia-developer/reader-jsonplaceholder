document.addEventListener("DOMContentLoaded", () => {
  const container = document.getElementById("content-jsonplaceholder-data");
  const pagination = document.getElementById("pagination");

  const phrases = rjsonp_data.data;
  if(!phrases.length) {
    container.innerHTML = `
      <p class="empty-message">
        Por el momento no se recepcionó los datos de la API
      </p>
    `;
    return;
  }
  
  const itemsPerPage = 12;
  let currentPage = 1;

  function renderPage(page) {
    currentPage = page;

    const start = (page - 1) * itemsPerPage;
    const end = start + itemsPerPage;

    const currentItems = phrases.slice(start, end);

    container.innerHTML = currentItems
      .map(
        item => `
          <div class="phrase">
            <h3>${escapeHtml(item.title || "")}</h3>
            <p>${escapeHtml(item.body || "")}</p>
          </div>
        `
      )
      .join("");

    renderPagination();
  }

  function renderPagination() {
    const totalPages = Math.ceil(phrases.length / itemsPerPage);

    pagination.innerHTML = "";

    for (let i = 1; i <= totalPages; i++) {
      const button = document.createElement("button");

      button.textContent = i;
      button.className = i === currentPage ? "active" : "";

      button.addEventListener("click", () => renderPage(i));

      pagination.appendChild(button);
    }
  }

  function escapeHtml(text) {
    const div = document.createElement("div");
    div.textContent = text;
    return div.innerHTML;
  }

  renderPage(1);
});