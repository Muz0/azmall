/**
 * Azmall — localStorage Cart
 *
 * Cart structure: [{ id, name, price, cover, slug, qty }, ...]
 */
var AzmallCart = (function () {
  var STORAGE_KEY = 'azmall_cart';

  function getAll() {
    try {
      return JSON.parse(localStorage.getItem(STORAGE_KEY)) || [];
    } catch (e) {
      return [];
    }
  }

  function save(items) {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(items));
    updateBadge();
  }

  function add(product) {
    var items = getAll();
    var existing = null;
    for (var i = 0; i < items.length; i++) {
      if (items[i].id === product.id) {
        existing = items[i];
        break;
      }
    }
    if (existing) {
      existing.qty += 1;
    } else {
      items.push({
        id: product.id,
        name: product.name,
        price: parseFloat(product.price),
        cover: product.cover,
        slug: product.slug,
        qty: 1
      });
    }
    save(items);
    return items;
  }

  function updateQty(id, qty) {
    var items = getAll();
    for (var i = 0; i < items.length; i++) {
      if (items[i].id === id) {
        if (qty <= 0) {
          items.splice(i, 1);
        } else {
          items[i].qty = qty;
        }
        break;
      }
    }
    save(items);
    return items;
  }

  function remove(id) {
    var items = getAll();
    items = items.filter(function (item) { return item.id !== id; });
    save(items);
    return items;
  }

  function clear() {
    save([]);
  }

  function totalItems() {
    var items = getAll();
    var count = 0;
    for (var i = 0; i < items.length; i++) {
      count += items[i].qty;
    }
    return count;
  }

  function totalPrice() {
    var items = getAll();
    var sum = 0;
    for (var i = 0; i < items.length; i++) {
      sum += items[i].price * items[i].qty;
    }
    return sum;
  }

  function updateBadge() {
    var count = totalItems();
    var badges = document.querySelectorAll('.js-cart-badge');
    for (var i = 0; i < badges.length; i++) {
      if (count > 0) {
        badges[i].textContent = count;
        badges[i].style.display = '';
      } else {
        badges[i].style.display = 'none';
      }
    }
  }

  // Init: bind add-to-cart buttons + update badge on page load
  document.addEventListener('DOMContentLoaded', function () {
    updateBadge();

    document.addEventListener('click', function (e) {
      var btn = e.target.closest('.js-add-to-cart');
      if (!btn) return;
      e.preventDefault();

      var product = {
        id: parseInt(btn.dataset.id),
        name: btn.dataset.name,
        price: btn.dataset.price,
        cover: btn.dataset.cover,
        slug: btn.dataset.slug
      };

      add(product);

      // Brief visual feedback
      var original = btn.textContent;
      btn.textContent = '✓';
      btn.style.background = 'var(--cyc-primary-color)';
      btn.style.color = '#fff';
      setTimeout(function () {
        btn.textContent = original;
        btn.style.background = '';
        btn.style.color = '';
      }, 800);
    });
  });

  return {
    getAll: getAll,
    add: add,
    updateQty: updateQty,
    remove: remove,
    clear: clear,
    totalItems: totalItems,
    totalPrice: totalPrice,
    updateBadge: updateBadge
  };
})();
