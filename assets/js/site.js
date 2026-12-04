(() => {
  "use strict";

  const cartKey = "mochi-mittens-cart";
  const maxQuantity = 99;
  const currency = new Intl.NumberFormat("en-PK", {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  });
  const announcer = document.querySelector("[data-cart-status]");
  let sessionCart = {};

  const money = (paisa) => `Rs. ${currency.format(paisa / 100)}`;

  function announce(message) {
    if (announcer) announcer.textContent = message;
  }

  function readCart() {
    try {
      const stored = JSON.parse(localStorage.getItem(cartKey) || "{}");
      if (!stored || typeof stored !== "object" || Array.isArray(stored)) return {};
      return Object.fromEntries(Object.entries(stored).filter(([id, quantity]) => {
        return /^[1-9]\d*$/.test(id) && Number.isSafeInteger(quantity) && quantity > 0;
      }));
    } catch {
      return sessionCart;
    }
  }

  function saveCart(cart) {
    sessionCart = cart;
    try {
      localStorage.setItem(cartKey, JSON.stringify(cart));
    } catch {
      // The current page can still keep a cart if browser storage is unavailable.
    }
  }

  function element(tag, className, text) {
    const node = document.createElement(tag);
    if (className) node.className = className;
    if (text !== undefined) node.textContent = text;
    return node;
  }

  function productRecord(id, name, price, stock) {
    const available = Number(stock);
    return {
      id: String(id),
      name,
      price: Math.round(Number(price) * 100),
      stock: available,
      limit: Math.min(available, maxQuantity)
    };
  }

  // Use the current page's catalog to review availability and calculate subtotals.
  function cartLines(cart, products) {
    return Object.entries(cart).flatMap(([id, quantity]) => {
      const product = products.get(id);
      if (!product || product.stock < 1) return [];
      return [{ ...product, quantity: Math.min(quantity, product.limit) }];
    });
  }

  function totalFor(lines) {
    return lines.reduce((total, item) => total + item.price * item.quantity, 0);
  }

  function initMenu() {
    const toggle = document.querySelector("[data-menu-toggle]");
    const nav = toggle && document.getElementById(toggle.getAttribute("aria-controls"));
    if (!nav) return;

    function setOpen(open) {
      toggle.setAttribute("aria-expanded", String(open));
      nav.toggleAttribute("data-open", open);
    }

    toggle.addEventListener("click", () => setOpen(toggle.getAttribute("aria-expanded") !== "true"));
    nav.addEventListener("click", (event) => {
      if (event.target.closest("a")) setOpen(false);
    });
    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape" && toggle.getAttribute("aria-expanded") === "true") {
        setOpen(false);
        toggle.focus();
      }
    });
  }

  function initSliders() {
    document.querySelectorAll("[data-slider]").forEach((slider) => {
      const slides = Array.from(slider.querySelectorAll("[data-slide]"));
      const dots = Array.from(slider.querySelectorAll("[data-slide-to]"));
      const status = slider.querySelector("[data-slider-status]");
      if (slides.length < 2) return;
      let current = 0;

      function showSlide(index, announceChange = true) {
        current = (index + slides.length) % slides.length;
        slides.forEach((slide, number) => { slide.hidden = number !== current; });
        dots.forEach((dot) => {
          dot.setAttribute("aria-current", String(Number(dot.dataset.slideTo) === current));
        });
        if (status && announceChange) status.textContent = `Slide ${current + 1} of ${slides.length}`;
      }

      slider.querySelector("[data-slide-prev]")?.addEventListener("click", () => showSlide(current - 1));
      slider.querySelector("[data-slide-next]")?.addEventListener("click", () => showSlide(current + 1));
      dots.forEach((dot) => dot.addEventListener("click", () => showSlide(Number(dot.dataset.slideTo))));
      showSlide(0, false);
    });
  }

  function quantityButton(item, action, display, label, disabled = false) {
    const button = element("button", action === "remove" ? "text-button" : "quantity-button", display);
    button.type = "button";
    button.setAttribute("aria-label", `${label} ${item.name}`);
    button.dataset.cartAction = action;
    button.dataset.productId = item.id;
    button.disabled = disabled;
    return button;
  }

  function renderCartLine(item) {
    const line = element("li", "cart-line");
    const detail = element("div", "cart-line-detail");
    detail.append(element("strong", "", item.name), element("span", "cart-row-price", money(item.price * item.quantity)));
    const controls = element("div", "cart-controls");
    controls.append(
      quantityButton(item, "decrease", "−", "Decrease quantity for", item.quantity === 1),
      element("span", "", String(item.quantity)),
      quantityButton(item, "increase", "+", "Increase quantity for", item.quantity >= item.limit),
      quantityButton(item, "remove", "Remove", "Remove")
    );
    line.append(detail, controls);
    return line;
  }

  function initShop() {
    const shop = document.querySelector("[data-shop]");
    if (!shop) return null;

    const filters = shop.querySelector("[data-shop-filters]");
    const grid = shop.querySelector("[data-product-grid]");
    const results = shop.querySelector("[data-shop-results]");
    const noResults = shop.querySelector("[data-shop-empty]");
    const addFeedback = new WeakMap();
    const listings = Array.from(grid.querySelectorAll("[data-shop-product]"), (card) => {
      const { productId, name, price, stock, category } = card.dataset;
      const categoryText = card.querySelector(".product-category").textContent;
      const description = card.querySelector(".product-description").textContent;
      return {
        card,
        category,
        searchText: `${name} ${categoryText} ${description}`.toLocaleLowerCase(),
        product: productRecord(productId, name, price, stock)
      };
    });
    // Keep the catalog order separate from the lookup used by cart buttons.
    const items = new Map(listings.map(({ product }) => [product.id, product]));

    function filterProducts() {
      const query = filters.elements.q.value.trim().toLocaleLowerCase();
      const category = filters.elements.category.value;
      const sorter = filters.elements.sort.value;
      const ordered = listings.slice();

      if (sorter === "price-low") ordered.sort((a, b) => a.product.price - b.product.price);
      if (sorter === "price-high") ordered.sort((a, b) => b.product.price - a.product.price);
      if (sorter === "name") ordered.sort((a, b) => a.product.name.localeCompare(b.product.name));

      let count = 0;
      for (const { card, category: listingCategory, searchText } of ordered) {
        const matches = (!category || listingCategory === category) && searchText.includes(query);
        card.hidden = !matches;
        if (matches) count++;
      }
      grid.append(...ordered.map(({ card }) => card));
      results.textContent = `${count} ${count === 1 ? "plushie" : "plushies"}`;
      noResults.hidden = count > 0;
    }

    filters.addEventListener("input", filterProducts);
    filters.addEventListener("change", filterProducts);
    filters.addEventListener("submit", (event) => {
      event.preventDefault();
      filterProducts();
    });
    filters.addEventListener("reset", (event) => {
      event.preventDefault();
      filters.elements.q.value = "";
      filters.elements.category.value = "";
      filters.elements.sort.value = "featured";
      filterProducts();
    });
    filterProducts();

    const panel = shop.querySelector("[data-shop-cart]");
    const list = panel.querySelector("[data-cart-items]");
    const checkout = panel.querySelector("[data-cart-checkout]");
    const clear = panel.querySelector("[data-cart-clear]");
    const empty = panel.querySelector("[data-cart-empty]");
    const total = panel.querySelector("[data-cart-total]");

    function refreshShop(cart) {
      const lines = cartLines(cart, items);
      const hasItems = lines.length > 0;
      list.replaceChildren(...lines.map(renderCartLine));
      empty.hidden = hasItems;
      total.textContent = money(totalFor(lines));
      clear.hidden = !hasItems;
      checkout.setAttribute("aria-disabled", String(!hasItems));
    }

    grid.addEventListener("click", (event) => {
      const button = event.target.closest("[data-add-to-cart]");
      if (!button) return;
      const item = items.get(button.closest("[data-shop-product]").dataset.productId);
      const cart = readCart();
      const quantity = cart[item.id] || 0;
      if (quantity >= item.limit) {
        announce(item.stock > item.limit
          ? `You can order up to ${item.limit} of ${item.name} at a time.`
          : `Only ${item.stock} available for ${item.name}.`);
        return;
      }
      cart[item.id] = quantity + 1;
      updateCart(cart, `${item.name} added. ${cart[item.id]} in your cart.`);
      window.clearTimeout(addFeedback.get(button));
      button.textContent = "Added!";
      addFeedback.set(button, window.setTimeout(() => { button.textContent = "Add to cart"; }, 1000));
    });

    list.addEventListener("click", (event) => {
      const button = event.target.closest("[data-cart-action]");
      if (!button) return;
      const item = items.get(button.dataset.productId);
      const action = button.dataset.cartAction;
      const cart = readCart();
      const quantity = Math.min(cart[item.id] || 0, item.limit);
      const next = action === "increase" ? Math.min(quantity + 1, item.limit) : quantity - 1;

      if (action === "remove" || next <= 0) delete cart[item.id];
      else cart[item.id] = next;

      updateCart(cart, cart[item.id] ? `${item.name} quantity is now ${cart[item.id]}.` : `${item.name} removed.`);

      // Rebuilds replace the old button. Put keyboard focus back into the cart.
      const previousControl = list.querySelector(`[data-product-id="${item.id}"][data-cart-action="${action}"]:enabled`);
      const itemControl = list.querySelector(`[data-product-id="${item.id}"]:enabled`);
      (previousControl || itemControl || list.querySelector("button:enabled") || checkout).focus();
    });

    clear.addEventListener("click", () => {
      updateCart({}, "Cart cleared.");
      checkout.focus();
    });
    checkout.addEventListener("click", (event) => {
      if (checkout.getAttribute("aria-disabled") !== "true") return;
      event.preventDefault();
      announce("Add a plushie before checking out.");
    });
    return refreshShop;
  }

  function initCheckout() {
    const form = document.querySelector("#checkout-form");
    const field = document.querySelector("#checkout-cart");
    const summary = document.querySelector("#checkout-summary");
    const source = document.querySelector("#checkout-products");
    if (!form || !field || !summary || !source) return null;
    const submit = form.querySelector('[type="submit"]');

    let products;
    try {
      products = new Map(JSON.parse(source.textContent).map((product) => {
        const record = productRecord(product.product_id, product.name, product.price, product.stock);
        return [record.id, record];
      }));
    } catch {
      summary.textContent = "We couldn't load the cart details. Return to the shop and try again.";
      submit.disabled = true;
      return null;
    }

    function refreshCheckout(cart) {
      const lines = cartLines(cart, products);
      const reviewedCart = Object.fromEntries(lines.map(({ id, quantity }) => [id, quantity]));
      field.value = JSON.stringify(reviewedCart);
      submit.disabled = lines.length === 0;

      if (!lines.length) {
        summary.textContent = "Your cart is empty. Add a plushie from the shop to continue.";
        return;
      }

      const list = element("ul", "cart-items");
      lines.forEach((item) => {
        const line = element("li", "cart-line-detail");
        line.append(element("span", "", `${item.name} × ${item.quantity}`),
          element("strong", "", money(item.price * item.quantity)));
        list.append(line);
      });
      const total = element("div", "cart-total");
      total.append(element("span", "", "Total"), element("strong", "", money(totalFor(lines))));
      summary.replaceChildren(list, total);
      const adjusted = Object.keys(cart).some((id) => cart[id] !== reviewedCart[id]);
      if (adjusted) summary.prepend(element("p", "notice", "Stock has changed. Please review your updated cart."));
    }

    form.addEventListener("submit", (event) => {
      refreshCheckout(readCart());
      if (field.value === "{}") {
        event.preventDefault();
        announce("Add a plushie before placing your order.");
      }
    });
    return refreshCheckout;
  }

  function initFormValidation() {
    let errorId = 0;
    document.querySelectorAll("form[data-validate]").forEach((form) => {
      form.noValidate = true;
      const errors = new WeakMap();

      function issueFor(field) {
        const value = field.value.trim();
        if (field.required && !value) return "Please fill in this field.";
        if (field.type === "tel" && value) {
          const digits = value.replace(/\D/g, "");
          if (!/^[+0-9() .-]+$/.test(value) || digits.length < 7 || digits.length > 15) {
            return "Enter a phone number with 7 to 15 digits.";
          }
        }
        return field.validity.valid ? "" : field.validationMessage;
      }

      function showError(field, message) {
        const existing = errors.get(field);
        if (message && !existing) {
          const note = element("span", "field-error", message);
          note.id = `field-error-${++errorId}`;
          // Keep a wrapping label's text and validation feedback accessible separately.
          const labelText = field.closest("label")?.querySelector(":scope > span");
          if (labelText && !field.hasAttribute("aria-label") && !field.hasAttribute("aria-labelledby")) {
            if (!labelText.id) labelText.id = `field-label-${errorId}`;
            field.setAttribute("aria-labelledby", labelText.id);
          }
          field.insertAdjacentElement("afterend", note);
          const describedBy = field.getAttribute("aria-describedby");
          errors.set(field, { note, describedBy });
          field.setAttribute("aria-describedby", describedBy ? `${describedBy} ${note.id}` : note.id);
          field.setAttribute("aria-invalid", "true");
        } else if (message) {
          existing.note.textContent = message;
        } else if (existing) {
          existing.note.remove();
          errors.delete(field);
          field.removeAttribute("aria-invalid");
          if (existing.describedBy) field.setAttribute("aria-describedby", existing.describedBy);
          else field.removeAttribute("aria-describedby");
        }
      }

      form.addEventListener("submit", (event) => {
        let firstInvalid;
        for (const field of form.elements) {
          if (!field.willValidate) continue;
          const problem = issueFor(field);
          showError(field, problem);
          if (problem && !firstInvalid) firstInvalid = field;
        }
        if (firstInvalid) {
          event.preventDefault();
          firstInvalid.focus();
        }
      });
      form.addEventListener("input", (event) => {
        if (errors.has(event.target)) showError(event.target, issueFor(event.target));
      });
    });
  }

  function refreshCart(cart) {
    const count = Object.values(cart).reduce((total, quantity) => total + quantity, 0);
    document.querySelectorAll("[data-cart-count]").forEach((node) => { node.textContent = count; });
    refreshShop?.(cart);
    refreshCheckout?.(cart);
  }

  function updateCart(cart, message) {
    saveCart(cart);
    refreshCart(cart);
    announce(message);
  }

  if (document.querySelector("[data-clear-cart]")) saveCart({});
  initMenu();
  initSliders();
  const refreshShop = initShop();
  const refreshCheckout = initCheckout();
  initFormValidation();
  refreshCart(readCart());
  window.addEventListener("storage", (event) => {
    if (event.key === cartKey || event.key === null) refreshCart(readCart());
  });
})();
