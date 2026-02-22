/******/ (() => { // webpackBootstrap
/******/ 	"use strict";
/******/ 	var __webpack_modules__ = ({

/***/ "./src/ts/archive-pokemon-filter.ts"
/*!******************************************!*\
  !*** ./src/ts/archive-pokemon-filter.ts ***!
  \******************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
function _regenerator() { /*! regenerator-runtime -- Copyright (c) 2014-present, Facebook, Inc. -- license (MIT): https://github.com/babel/babel/blob/main/packages/babel-helpers/LICENSE */ var e, t, r = "function" == typeof Symbol ? Symbol : {}, n = r.iterator || "@@iterator", o = r.toStringTag || "@@toStringTag"; function i(r, n, o, i) { var c = n && n.prototype instanceof Generator ? n : Generator, u = Object.create(c.prototype); return _regeneratorDefine2(u, "_invoke", function (r, n, o) { var i, c, u, f = 0, p = o || [], y = !1, G = { p: 0, n: 0, v: e, a: d, f: d.bind(e, 4), d: function d(t, r) { return i = t, c = 0, u = e, G.n = r, a; } }; function d(r, n) { for (c = r, u = n, t = 0; !y && f && !o && t < p.length; t++) { var o, i = p[t], d = G.p, l = i[2]; r > 3 ? (o = l === n) && (u = i[(c = i[4]) ? 5 : (c = 3, 3)], i[4] = i[5] = e) : i[0] <= d && ((o = r < 2 && d < i[1]) ? (c = 0, G.v = n, G.n = i[1]) : d < l && (o = r < 3 || i[0] > n || n > l) && (i[4] = r, i[5] = n, G.n = l, c = 0)); } if (o || r > 1) return a; throw y = !0, n; } return function (o, p, l) { if (f > 1) throw TypeError("Generator is already running"); for (y && 1 === p && d(p, l), c = p, u = l; (t = c < 2 ? e : u) || !y;) { i || (c ? c < 3 ? (c > 1 && (G.n = -1), d(c, u)) : G.n = u : G.v = u); try { if (f = 2, i) { if (c || (o = "next"), t = i[o]) { if (!(t = t.call(i, u))) throw TypeError("iterator result is not an object"); if (!t.done) return t; u = t.value, c < 2 && (c = 0); } else 1 === c && (t = i["return"]) && t.call(i), c < 2 && (u = TypeError("The iterator does not provide a '" + o + "' method"), c = 1); i = e; } else if ((t = (y = G.n < 0) ? u : r.call(n, G)) !== a) break; } catch (t) { i = e, c = 1, u = t; } finally { f = 1; } } return { value: t, done: y }; }; }(r, o, i), !0), u; } var a = {}; function Generator() {} function GeneratorFunction() {} function GeneratorFunctionPrototype() {} t = Object.getPrototypeOf; var c = [][n] ? t(t([][n]())) : (_regeneratorDefine2(t = {}, n, function () { return this; }), t), u = GeneratorFunctionPrototype.prototype = Generator.prototype = Object.create(c); function f(e) { return Object.setPrototypeOf ? Object.setPrototypeOf(e, GeneratorFunctionPrototype) : (e.__proto__ = GeneratorFunctionPrototype, _regeneratorDefine2(e, o, "GeneratorFunction")), e.prototype = Object.create(u), e; } return GeneratorFunction.prototype = GeneratorFunctionPrototype, _regeneratorDefine2(u, "constructor", GeneratorFunctionPrototype), _regeneratorDefine2(GeneratorFunctionPrototype, "constructor", GeneratorFunction), GeneratorFunction.displayName = "GeneratorFunction", _regeneratorDefine2(GeneratorFunctionPrototype, o, "GeneratorFunction"), _regeneratorDefine2(u), _regeneratorDefine2(u, o, "Generator"), _regeneratorDefine2(u, n, function () { return this; }), _regeneratorDefine2(u, "toString", function () { return "[object Generator]"; }), (_regenerator = function _regenerator() { return { w: i, m: f }; })(); }
function _regeneratorDefine2(e, r, n, t) { var i = Object.defineProperty; try { i({}, "", {}); } catch (e) { i = 0; } _regeneratorDefine2 = function _regeneratorDefine(e, r, n, t) { function o(r, n) { _regeneratorDefine2(e, r, function (e) { return this._invoke(r, n, e); }); } r ? i ? i(e, r, { value: n, enumerable: !t, configurable: !t, writable: !t }) : e[r] = n : (o("next", 0), o("throw", 1), o("return", 2)); }, _regeneratorDefine2(e, r, n, t); }
function asyncGeneratorStep(n, t, e, r, o, a, c) { try { var i = n[a](c), u = i.value; } catch (n) { return void e(n); } i.done ? t(u) : Promise.resolve(u).then(r, o); }
function _asyncToGenerator(n) { return function () { var t = this, e = arguments; return new Promise(function (r, o) { var a = n.apply(t, e); function _next(n) { asyncGeneratorStep(a, r, o, _next, _throw, "next", n); } function _throw(n) { asyncGeneratorStep(a, r, o, _next, _throw, "throw", n); } _next(void 0); }); }; }
var POKEAPI_TYPE_ENDPOINT = 'https://pokeapi.co/api/v2/type?limit=5&offset=0';
var FILTER_PARAM_NAME = 'pokemon_type';
var SESSION_CACHE_KEY = 'pokedex_pokemon_types_top_5';
var formatTypeLabel = function formatTypeLabel(value) {
  if ('' === value) {
    return '';
  }
  return value.split('-').map(function (chunk) {
    if ('' === chunk) {
      return '';
    }
    return chunk.charAt(0).toUpperCase() + chunk.slice(1);
  }).join(' ');
};
var getTypesFromSessionCache = function getTypesFromSessionCache() {
  try {
    var cachedRaw = window.sessionStorage.getItem(SESSION_CACHE_KEY);
    if (null === cachedRaw || '' === cachedRaw) {
      return [];
    }
    var cachedValue = JSON.parse(cachedRaw);
    if (false === Array.isArray(cachedValue)) {
      return [];
    }
    return cachedValue.filter(function (item) {
      if (false === item instanceof Object || null === item) {
        return false;
      }
      var record = item;
      return 'string' === typeof record.name && 'string' === typeof record.url;
    });
  } catch (_unused) {
    return [];
  }
};
var setTypesInSessionCache = function setTypesInSessionCache(types) {
  try {
    window.sessionStorage.setItem(SESSION_CACHE_KEY, JSON.stringify(types));
  } catch (_unused2) {
    // Ignore storage failures and keep runtime behavior.
  }
};
var appendTypeOptions = function appendTypeOptions(selectElement, types) {
  types.forEach(function (typeItem) {
    var optionElement = document.createElement('option');
    optionElement.value = typeItem.name;
    optionElement.textContent = formatTypeLabel(typeItem.name);
    selectElement.append(optionElement);
  });
};
var renderTypeOptions = /*#__PURE__*/function () {
  var _ref = _asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee(selectElement) {
    var _currentUrl$searchPar;
    var results, response, payload, currentUrl, selectedType;
    return _regenerator().w(function (_context) {
      while (1) switch (_context.n) {
        case 0:
          results = getTypesFromSessionCache();
          if (!(true === (0 === results.length))) {
            _context.n = 4;
            break;
          }
          _context.n = 1;
          return fetch(POKEAPI_TYPE_ENDPOINT);
        case 1:
          response = _context.v;
          if (!(false === response.ok)) {
            _context.n = 2;
            break;
          }
          return _context.a(2);
        case 2:
          _context.n = 3;
          return response.json();
        case 3:
          payload = _context.v;
          results = Array.isArray(payload.results) ? payload.results : [];
          if (true === 0 < results.length) {
            setTypesInSessionCache(results);
          }
        case 4:
          currentUrl = new URL(window.location.href);
          selectedType = (_currentUrl$searchPar = currentUrl.searchParams.get(FILTER_PARAM_NAME)) !== null && _currentUrl$searchPar !== void 0 ? _currentUrl$searchPar : '';
          appendTypeOptions(selectElement, results);
          if ('' !== selectedType) {
            selectElement.value = selectedType;
          }
        case 5:
          return _context.a(2);
      }
    }, _callee);
  }));
  return function renderTypeOptions(_x) {
    return _ref.apply(this, arguments);
  };
}();
var bindTypeFilterNavigation = function bindTypeFilterNavigation(selectElement) {
  selectElement.addEventListener('change', function () {
    var selectedValue = selectElement.value;
    var nextUrl = new URL(window.location.href);
    if ('' === selectedValue) {
      nextUrl.searchParams["delete"](FILTER_PARAM_NAME);
    } else {
      nextUrl.searchParams.set(FILTER_PARAM_NAME, selectedValue);
    }
    nextUrl.searchParams["delete"]('paged');
    window.location.assign(nextUrl.toString());
  });
};
var bootstrapPokemonArchiveFilter = function bootstrapPokemonArchiveFilter() {
  var selectElement = document.querySelector('[data-role="pokemon-type-filter"]');
  if (null === selectElement) {
    return;
  }
  void renderTypeOptions(selectElement);
  bindTypeFilterNavigation(selectElement);
};
document.addEventListener('DOMContentLoaded', bootstrapPokemonArchiveFilter);


/***/ },

/***/ "./src/ts/pokemon-random-from-pokeapi.ts"
/*!***********************************************!*\
  !*** ./src/ts/pokemon-random-from-pokeapi.ts ***!
  \***********************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
function _regenerator() { /*! regenerator-runtime -- Copyright (c) 2014-present, Facebook, Inc. -- license (MIT): https://github.com/babel/babel/blob/main/packages/babel-helpers/LICENSE */ var e, t, r = "function" == typeof Symbol ? Symbol : {}, n = r.iterator || "@@iterator", o = r.toStringTag || "@@toStringTag"; function i(r, n, o, i) { var c = n && n.prototype instanceof Generator ? n : Generator, u = Object.create(c.prototype); return _regeneratorDefine2(u, "_invoke", function (r, n, o) { var i, c, u, f = 0, p = o || [], y = !1, G = { p: 0, n: 0, v: e, a: d, f: d.bind(e, 4), d: function d(t, r) { return i = t, c = 0, u = e, G.n = r, a; } }; function d(r, n) { for (c = r, u = n, t = 0; !y && f && !o && t < p.length; t++) { var o, i = p[t], d = G.p, l = i[2]; r > 3 ? (o = l === n) && (u = i[(c = i[4]) ? 5 : (c = 3, 3)], i[4] = i[5] = e) : i[0] <= d && ((o = r < 2 && d < i[1]) ? (c = 0, G.v = n, G.n = i[1]) : d < l && (o = r < 3 || i[0] > n || n > l) && (i[4] = r, i[5] = n, G.n = l, c = 0)); } if (o || r > 1) return a; throw y = !0, n; } return function (o, p, l) { if (f > 1) throw TypeError("Generator is already running"); for (y && 1 === p && d(p, l), c = p, u = l; (t = c < 2 ? e : u) || !y;) { i || (c ? c < 3 ? (c > 1 && (G.n = -1), d(c, u)) : G.n = u : G.v = u); try { if (f = 2, i) { if (c || (o = "next"), t = i[o]) { if (!(t = t.call(i, u))) throw TypeError("iterator result is not an object"); if (!t.done) return t; u = t.value, c < 2 && (c = 0); } else 1 === c && (t = i["return"]) && t.call(i), c < 2 && (u = TypeError("The iterator does not provide a '" + o + "' method"), c = 1); i = e; } else if ((t = (y = G.n < 0) ? u : r.call(n, G)) !== a) break; } catch (t) { i = e, c = 1, u = t; } finally { f = 1; } } return { value: t, done: y }; }; }(r, o, i), !0), u; } var a = {}; function Generator() {} function GeneratorFunction() {} function GeneratorFunctionPrototype() {} t = Object.getPrototypeOf; var c = [][n] ? t(t([][n]())) : (_regeneratorDefine2(t = {}, n, function () { return this; }), t), u = GeneratorFunctionPrototype.prototype = Generator.prototype = Object.create(c); function f(e) { return Object.setPrototypeOf ? Object.setPrototypeOf(e, GeneratorFunctionPrototype) : (e.__proto__ = GeneratorFunctionPrototype, _regeneratorDefine2(e, o, "GeneratorFunction")), e.prototype = Object.create(u), e; } return GeneratorFunction.prototype = GeneratorFunctionPrototype, _regeneratorDefine2(u, "constructor", GeneratorFunctionPrototype), _regeneratorDefine2(GeneratorFunctionPrototype, "constructor", GeneratorFunction), GeneratorFunction.displayName = "GeneratorFunction", _regeneratorDefine2(GeneratorFunctionPrototype, o, "GeneratorFunction"), _regeneratorDefine2(u), _regeneratorDefine2(u, o, "Generator"), _regeneratorDefine2(u, n, function () { return this; }), _regeneratorDefine2(u, "toString", function () { return "[object Generator]"; }), (_regenerator = function _regenerator() { return { w: i, m: f }; })(); }
function _regeneratorDefine2(e, r, n, t) { var i = Object.defineProperty; try { i({}, "", {}); } catch (e) { i = 0; } _regeneratorDefine2 = function _regeneratorDefine(e, r, n, t) { function o(r, n) { _regeneratorDefine2(e, r, function (e) { return this._invoke(r, n, e); }); } r ? i ? i(e, r, { value: n, enumerable: !t, configurable: !t, writable: !t }) : e[r] = n : (o("next", 0), o("throw", 1), o("return", 2)); }, _regeneratorDefine2(e, r, n, t); }
function asyncGeneratorStep(n, t, e, r, o, a, c) { try { var i = n[a](c), u = i.value; } catch (n) { return void e(n); } i.done ? t(u) : Promise.resolve(u).then(r, o); }
function _asyncToGenerator(n) { return function () { var t = this, e = arguments; return new Promise(function (r, o) { var a = n.apply(t, e); function _next(n) { asyncGeneratorStep(a, r, o, _next, _throw, "next", n); } function _throw(n) { asyncGeneratorStep(a, r, o, _next, _throw, "throw", n); } _next(void 0); }); }; }
var RANDOM_POKEAPI_BUTTON_SELECTOR = '[data-role="pokemon-random-pokeapi-create-button"]';
var RANDOM_POKEAPI_MESSAGE_SELECTOR = '[data-role="pokemon-random-pokeapi-message"]';
var POKEAPI_POKEMON_LIST_ENDPOINT = 'https://pokeapi.co/api/v2/pokemon/';
var CREATE_POKEMON_ENDPOINT = '/?rest_route=/pokedex/v1/pokemon/create-from-pokeapi-random';
var escapeHtml = function escapeHtml(value) {
  return value.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#39;');
};
var isPokeApiListItem = function isPokeApiListItem(item) {
  if (false === item instanceof Object || null === item) {
    return false;
  }
  var record = item;
  return 'string' === typeof record.name && 'string' === typeof record.url;
};
var isCreatePokemonResponse = function isCreatePokemonResponse(payload) {
  if (false === payload instanceof Object || null === payload) {
    return false;
  }
  var record = payload;
  return 'string' === typeof record.status && 'string' === typeof record.message && 'string' === typeof record.pokemon_name && 'string' === typeof record.pokemon_url;
};
var buildPokeApiListUrl = function buildPokeApiListUrl(offset) {
  return "".concat(POKEAPI_POKEMON_LIST_ENDPOINT, "?limit=1&offset=").concat(offset);
};
var fetchPokeApiTotalCount = /*#__PURE__*/function () {
  var _ref = _asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee() {
    var response, payload;
    return _regenerator().w(function (_context) {
      while (1) switch (_context.n) {
        case 0:
          _context.n = 1;
          return fetch(buildPokeApiListUrl(0));
        case 1:
          response = _context.v;
          if (!(false === response.ok)) {
            _context.n = 2;
            break;
          }
          return _context.a(2, 0);
        case 2:
          _context.n = 3;
          return response.json();
        case 3:
          payload = _context.v;
          if (!(false === Number.isInteger(payload.count))) {
            _context.n = 4;
            break;
          }
          return _context.a(2, 0);
        case 4:
          return _context.a(2, Number(payload.count));
      }
    }, _callee);
  }));
  return function fetchPokeApiTotalCount() {
    return _ref.apply(this, arguments);
  };
}();
var fetchRandomPokeApiItem = /*#__PURE__*/function () {
  var _ref2 = _asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee2() {
    var totalCount, randomOffset, response, payload;
    return _regenerator().w(function (_context2) {
      while (1) switch (_context2.n) {
        case 0:
          _context2.n = 1;
          return fetchPokeApiTotalCount();
        case 1:
          totalCount = _context2.v;
          if (!(1 > totalCount)) {
            _context2.n = 2;
            break;
          }
          return _context2.a(2, null);
        case 2:
          randomOffset = Math.floor(Math.random() * totalCount);
          _context2.n = 3;
          return fetch(buildPokeApiListUrl(randomOffset));
        case 3:
          response = _context2.v;
          if (!(false === response.ok)) {
            _context2.n = 4;
            break;
          }
          return _context2.a(2, null);
        case 4:
          _context2.n = 5;
          return response.json();
        case 5:
          payload = _context2.v;
          if (!(false === Array.isArray(payload.results) || false === isPokeApiListItem(payload.results[0]))) {
            _context2.n = 6;
            break;
          }
          return _context2.a(2, null);
        case 6:
          return _context2.a(2, payload.results[0]);
      }
    }, _callee2);
  }));
  return function fetchRandomPokeApiItem() {
    return _ref2.apply(this, arguments);
  };
}();
var renderMessage = function renderMessage(messageElement, messageText, pokemonUrl) {
  var safeMessage = escapeHtml(messageText);
  var safePokemonUrl = escapeHtml(pokemonUrl);
  messageElement.innerHTML = "".concat(safeMessage, " <a href=\"").concat(safePokemonUrl, "\" class=\"alert-link\">View Pokemon</a>");
  messageElement.classList.remove('d-none');
};
var bindRandomPokeApiCreateButton = function bindRandomPokeApiCreateButton() {
  var buttonElement = document.querySelector(RANDOM_POKEAPI_BUTTON_SELECTOR);
  var messageElement = document.querySelector(RANDOM_POKEAPI_MESSAGE_SELECTOR);
  if (null === buttonElement || null === messageElement) {
    return;
  }
  buttonElement.addEventListener('click', /*#__PURE__*/_asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee3() {
    var _buttonElement$datase;
    var restNonce, randomPokemon, response, payload, _t;
    return _regenerator().w(function (_context3) {
      while (1) switch (_context3.p = _context3.n) {
        case 0:
          restNonce = (_buttonElement$datase = buttonElement.dataset.restNonce) !== null && _buttonElement$datase !== void 0 ? _buttonElement$datase : '';
          if (!('' === restNonce)) {
            _context3.n = 1;
            break;
          }
          return _context3.a(2);
        case 1:
          buttonElement.disabled = true;
          _context3.p = 2;
          _context3.n = 3;
          return fetchRandomPokeApiItem();
        case 3:
          randomPokemon = _context3.v;
          if (!(null === randomPokemon)) {
            _context3.n = 4;
            break;
          }
          return _context3.a(2);
        case 4:
          _context3.n = 5;
          return fetch(CREATE_POKEMON_ENDPOINT, {
            method: 'POST',
            headers: {
              Accept: 'application/json',
              'Content-Type': 'application/json',
              'X-WP-Nonce': restNonce
            },
            body: JSON.stringify({
              pokemon_name: randomPokemon.name,
              pokemon_url: randomPokemon.url
            })
          });
        case 5:
          response = _context3.v;
          if (!(false === response.ok)) {
            _context3.n = 6;
            break;
          }
          return _context3.a(2);
        case 6:
          _context3.n = 7;
          return response.json();
        case 7:
          payload = _context3.v;
          if (!(false === isCreatePokemonResponse(payload))) {
            _context3.n = 8;
            break;
          }
          return _context3.a(2);
        case 8:
          renderMessage(messageElement, payload.message, payload.pokemon_url);
          _context3.n = 10;
          break;
        case 9:
          _context3.p = 9;
          _t = _context3.v;
          return _context3.a(2);
        case 10:
          _context3.p = 10;
          buttonElement.disabled = false;
          return _context3.f(10);
        case 11:
          return _context3.a(2);
      }
    }, _callee3, null, [[2, 9, 10, 11]]);
  })));
};
document.addEventListener('DOMContentLoaded', bindRandomPokeApiCreateButton);


/***/ },

/***/ "./src/ts/pokemon-random.ts"
/*!**********************************!*\
  !*** ./src/ts/pokemon-random.ts ***!
  \**********************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
function _regenerator() { /*! regenerator-runtime -- Copyright (c) 2014-present, Facebook, Inc. -- license (MIT): https://github.com/babel/babel/blob/main/packages/babel-helpers/LICENSE */ var e, t, r = "function" == typeof Symbol ? Symbol : {}, n = r.iterator || "@@iterator", o = r.toStringTag || "@@toStringTag"; function i(r, n, o, i) { var c = n && n.prototype instanceof Generator ? n : Generator, u = Object.create(c.prototype); return _regeneratorDefine2(u, "_invoke", function (r, n, o) { var i, c, u, f = 0, p = o || [], y = !1, G = { p: 0, n: 0, v: e, a: d, f: d.bind(e, 4), d: function d(t, r) { return i = t, c = 0, u = e, G.n = r, a; } }; function d(r, n) { for (c = r, u = n, t = 0; !y && f && !o && t < p.length; t++) { var o, i = p[t], d = G.p, l = i[2]; r > 3 ? (o = l === n) && (u = i[(c = i[4]) ? 5 : (c = 3, 3)], i[4] = i[5] = e) : i[0] <= d && ((o = r < 2 && d < i[1]) ? (c = 0, G.v = n, G.n = i[1]) : d < l && (o = r < 3 || i[0] > n || n > l) && (i[4] = r, i[5] = n, G.n = l, c = 0)); } if (o || r > 1) return a; throw y = !0, n; } return function (o, p, l) { if (f > 1) throw TypeError("Generator is already running"); for (y && 1 === p && d(p, l), c = p, u = l; (t = c < 2 ? e : u) || !y;) { i || (c ? c < 3 ? (c > 1 && (G.n = -1), d(c, u)) : G.n = u : G.v = u); try { if (f = 2, i) { if (c || (o = "next"), t = i[o]) { if (!(t = t.call(i, u))) throw TypeError("iterator result is not an object"); if (!t.done) return t; u = t.value, c < 2 && (c = 0); } else 1 === c && (t = i["return"]) && t.call(i), c < 2 && (u = TypeError("The iterator does not provide a '" + o + "' method"), c = 1); i = e; } else if ((t = (y = G.n < 0) ? u : r.call(n, G)) !== a) break; } catch (t) { i = e, c = 1, u = t; } finally { f = 1; } } return { value: t, done: y }; }; }(r, o, i), !0), u; } var a = {}; function Generator() {} function GeneratorFunction() {} function GeneratorFunctionPrototype() {} t = Object.getPrototypeOf; var c = [][n] ? t(t([][n]())) : (_regeneratorDefine2(t = {}, n, function () { return this; }), t), u = GeneratorFunctionPrototype.prototype = Generator.prototype = Object.create(c); function f(e) { return Object.setPrototypeOf ? Object.setPrototypeOf(e, GeneratorFunctionPrototype) : (e.__proto__ = GeneratorFunctionPrototype, _regeneratorDefine2(e, o, "GeneratorFunction")), e.prototype = Object.create(u), e; } return GeneratorFunction.prototype = GeneratorFunctionPrototype, _regeneratorDefine2(u, "constructor", GeneratorFunctionPrototype), _regeneratorDefine2(GeneratorFunctionPrototype, "constructor", GeneratorFunction), GeneratorFunction.displayName = "GeneratorFunction", _regeneratorDefine2(GeneratorFunctionPrototype, o, "GeneratorFunction"), _regeneratorDefine2(u), _regeneratorDefine2(u, o, "Generator"), _regeneratorDefine2(u, n, function () { return this; }), _regeneratorDefine2(u, "toString", function () { return "[object Generator]"; }), (_regenerator = function _regenerator() { return { w: i, m: f }; })(); }
function _regeneratorDefine2(e, r, n, t) { var i = Object.defineProperty; try { i({}, "", {}); } catch (e) { i = 0; } _regeneratorDefine2 = function _regeneratorDefine(e, r, n, t) { function o(r, n) { _regeneratorDefine2(e, r, function (e) { return this._invoke(r, n, e); }); } r ? i ? i(e, r, { value: n, enumerable: !t, configurable: !t, writable: !t }) : e[r] = n : (o("next", 0), o("throw", 1), o("return", 2)); }, _regeneratorDefine2(e, r, n, t); }
function asyncGeneratorStep(n, t, e, r, o, a, c) { try { var i = n[a](c), u = i.value; } catch (n) { return void e(n); } i.done ? t(u) : Promise.resolve(u).then(r, o); }
function _asyncToGenerator(n) { return function () { var t = this, e = arguments; return new Promise(function (r, o) { var a = n.apply(t, e); function _next(n) { asyncGeneratorStep(a, r, o, _next, _throw, "next", n); } function _throw(n) { asyncGeneratorStep(a, r, o, _next, _throw, "throw", n); } _next(void 0); }); }; }
var RANDOM_POKEMON_BUTTON_SELECTOR = '[data-role="pokemon-random-button"]';
var RANDOM_POKEMON_RESULTS_SELECTOR = '[data-role="pokemon-random-results"]';
var RANDOM_POKEMON_ENDPOINT = '/?rest_route=/pokedex/v1/pokemon/random';
var escapeHtml = function escapeHtml(value) {
  return value.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#39;');
};
var isRandomPokemonPayload = function isRandomPokemonPayload(payload) {
  if (false === payload instanceof Object || null === payload) {
    return false;
  }
  var record = payload;
  return 'number' === typeof record.post_id && 'string' === typeof record.title && 'string' === typeof record.permalink && 'string' === typeof record.card_image_url && 'string' === typeof record.primary_type_name && 'number' === typeof record.pokedex_recent;
};
var buildRandomPokemonCardMarkup = function buildRandomPokemonCardMarkup(payload) {
  var safeTitle = escapeHtml(payload.title);
  var safePermalink = escapeHtml(payload.permalink);
  var safeImageUrl = escapeHtml(payload.card_image_url);
  var safePrimaryType = escapeHtml(payload.primary_type_name);
  var recentNumber = Number.isInteger(payload.pokedex_recent) ? payload.pokedex_recent : 0;
  var imageMarkup = '' !== payload.card_image_url ? "\n\t\t\t\t<a href=\"".concat(safePermalink, "\" class=\"d-block p-3 pb-0\">\n\t\t\t\t\t<img\n\t\t\t\t\t\tsrc=\"").concat(safeImageUrl, "\"\n\t\t\t\t\t\talt=\"").concat(safeTitle, "\"\n\t\t\t\t\t\tclass=\"img-fluid rounded-2 object-fit-contain w-100\"\n\t\t\t\t\t\tloading=\"lazy\"\n\t\t\t\t\t/>\n\t\t\t\t</a>\n\t\t\t") : '';
  var primaryTypeMarkup = '' !== payload.primary_type_name ? "\n\t\t\t\t<span class=\"badge text-bg-primary rounded-2 px-2 py-1\">\n\t\t\t\t\tPrimary: ".concat(safePrimaryType, "\n\t\t\t\t</span>\n\t\t\t") : '';
  var recentMarkup = 0 < recentNumber ? "\n\t\t\t\t<span class=\"badge text-bg-dark rounded-2 px-2 py-1\">\n\t\t\t\t\tRecent: ".concat(recentNumber, "\n\t\t\t\t</span>\n\t\t\t") : '';
  return "\n\t\t<div class=\"col\">\n\t\t\t<article class=\"card border rounded-2 shadow-sm h-100 bg-body-tertiary overflow-hidden\">\n\t\t\t\t".concat(imageMarkup, "\n\t\t\t\t<div class=\"card-body d-flex flex-column p-3\">\n\t\t\t\t\t<h2 class=\"h6 fw-bold mb-2\">\n\t\t\t\t\t\t<a href=\"").concat(safePermalink, "\" class=\"stretched-link text-decoration-none text-body\">\n\t\t\t\t\t\t\t").concat(safeTitle, "\n\t\t\t\t\t\t</a>\n\t\t\t\t\t</h2>\n\t\t\t\t\t<div class=\"mt-auto d-flex flex-wrap gap-2\">\n\t\t\t\t\t\t").concat(primaryTypeMarkup, "\n\t\t\t\t\t\t").concat(recentMarkup, "\n\t\t\t\t\t</div>\n\t\t\t\t</div>\n\t\t\t</article>\n\t\t</div>\n\t");
};
var bindRandomPokemonButton = function bindRandomPokemonButton() {
  var buttonElement = document.querySelector(RANDOM_POKEMON_BUTTON_SELECTOR);
  var resultsElement = document.querySelector(RANDOM_POKEMON_RESULTS_SELECTOR);
  if (null === buttonElement || null === resultsElement) {
    return;
  }
  buttonElement.addEventListener('click', /*#__PURE__*/_asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee() {
    var response, payload, _t;
    return _regenerator().w(function (_context) {
      while (1) switch (_context.p = _context.n) {
        case 0:
          buttonElement.disabled = true;
          _context.p = 1;
          _context.n = 2;
          return fetch(RANDOM_POKEMON_ENDPOINT, {
            method: 'GET',
            headers: {
              Accept: 'application/json'
            }
          });
        case 2:
          response = _context.v;
          if (!(false === response.ok)) {
            _context.n = 3;
            break;
          }
          return _context.a(2);
        case 3:
          _context.n = 4;
          return response.json();
        case 4:
          payload = _context.v;
          if (!(false === isRandomPokemonPayload(payload))) {
            _context.n = 5;
            break;
          }
          return _context.a(2);
        case 5:
          resultsElement.innerHTML = buildRandomPokemonCardMarkup(payload);
          resultsElement.classList.remove('d-none');
          _context.n = 7;
          break;
        case 6:
          _context.p = 6;
          _t = _context.v;
          return _context.a(2);
        case 7:
          _context.p = 7;
          buttonElement.disabled = false;
          return _context.f(7);
        case 8:
          return _context.a(2);
      }
    }, _callee, null, [[1, 6, 7, 8]]);
  })));
};
document.addEventListener('DOMContentLoaded', bindRandomPokemonButton);


/***/ },

/***/ "./src/ts/single-pokemon-oldest-version.ts"
/*!*************************************************!*\
  !*** ./src/ts/single-pokemon-oldest-version.ts ***!
  \*************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
function _regenerator() { /*! regenerator-runtime -- Copyright (c) 2014-present, Facebook, Inc. -- license (MIT): https://github.com/babel/babel/blob/main/packages/babel-helpers/LICENSE */ var e, t, r = "function" == typeof Symbol ? Symbol : {}, n = r.iterator || "@@iterator", o = r.toStringTag || "@@toStringTag"; function i(r, n, o, i) { var c = n && n.prototype instanceof Generator ? n : Generator, u = Object.create(c.prototype); return _regeneratorDefine2(u, "_invoke", function (r, n, o) { var i, c, u, f = 0, p = o || [], y = !1, G = { p: 0, n: 0, v: e, a: d, f: d.bind(e, 4), d: function d(t, r) { return i = t, c = 0, u = e, G.n = r, a; } }; function d(r, n) { for (c = r, u = n, t = 0; !y && f && !o && t < p.length; t++) { var o, i = p[t], d = G.p, l = i[2]; r > 3 ? (o = l === n) && (u = i[(c = i[4]) ? 5 : (c = 3, 3)], i[4] = i[5] = e) : i[0] <= d && ((o = r < 2 && d < i[1]) ? (c = 0, G.v = n, G.n = i[1]) : d < l && (o = r < 3 || i[0] > n || n > l) && (i[4] = r, i[5] = n, G.n = l, c = 0)); } if (o || r > 1) return a; throw y = !0, n; } return function (o, p, l) { if (f > 1) throw TypeError("Generator is already running"); for (y && 1 === p && d(p, l), c = p, u = l; (t = c < 2 ? e : u) || !y;) { i || (c ? c < 3 ? (c > 1 && (G.n = -1), d(c, u)) : G.n = u : G.v = u); try { if (f = 2, i) { if (c || (o = "next"), t = i[o]) { if (!(t = t.call(i, u))) throw TypeError("iterator result is not an object"); if (!t.done) return t; u = t.value, c < 2 && (c = 0); } else 1 === c && (t = i["return"]) && t.call(i), c < 2 && (u = TypeError("The iterator does not provide a '" + o + "' method"), c = 1); i = e; } else if ((t = (y = G.n < 0) ? u : r.call(n, G)) !== a) break; } catch (t) { i = e, c = 1, u = t; } finally { f = 1; } } return { value: t, done: y }; }; }(r, o, i), !0), u; } var a = {}; function Generator() {} function GeneratorFunction() {} function GeneratorFunctionPrototype() {} t = Object.getPrototypeOf; var c = [][n] ? t(t([][n]())) : (_regeneratorDefine2(t = {}, n, function () { return this; }), t), u = GeneratorFunctionPrototype.prototype = Generator.prototype = Object.create(c); function f(e) { return Object.setPrototypeOf ? Object.setPrototypeOf(e, GeneratorFunctionPrototype) : (e.__proto__ = GeneratorFunctionPrototype, _regeneratorDefine2(e, o, "GeneratorFunction")), e.prototype = Object.create(u), e; } return GeneratorFunction.prototype = GeneratorFunctionPrototype, _regeneratorDefine2(u, "constructor", GeneratorFunctionPrototype), _regeneratorDefine2(GeneratorFunctionPrototype, "constructor", GeneratorFunction), GeneratorFunction.displayName = "GeneratorFunction", _regeneratorDefine2(GeneratorFunctionPrototype, o, "GeneratorFunction"), _regeneratorDefine2(u), _regeneratorDefine2(u, o, "Generator"), _regeneratorDefine2(u, n, function () { return this; }), _regeneratorDefine2(u, "toString", function () { return "[object Generator]"; }), (_regenerator = function _regenerator() { return { w: i, m: f }; })(); }
function _regeneratorDefine2(e, r, n, t) { var i = Object.defineProperty; try { i({}, "", {}); } catch (e) { i = 0; } _regeneratorDefine2 = function _regeneratorDefine(e, r, n, t) { function o(r, n) { _regeneratorDefine2(e, r, function (e) { return this._invoke(r, n, e); }); } r ? i ? i(e, r, { value: n, enumerable: !t, configurable: !t, writable: !t }) : e[r] = n : (o("next", 0), o("throw", 1), o("return", 2)); }, _regeneratorDefine2(e, r, n, t); }
function asyncGeneratorStep(n, t, e, r, o, a, c) { try { var i = n[a](c), u = i.value; } catch (n) { return void e(n); } i.done ? t(u) : Promise.resolve(u).then(r, o); }
function _asyncToGenerator(n) { return function () { var t = this, e = arguments; return new Promise(function (r, o) { var a = n.apply(t, e); function _next(n) { asyncGeneratorStep(a, r, o, _next, _throw, "next", n); } function _throw(n) { asyncGeneratorStep(a, r, o, _next, _throw, "throw", n); } _next(void 0); }); }; }
var OLDEST_VERSION_BUTTON_SELECTOR = '[data-role="pokemon-oldest-version-button"]';
var OLDEST_VERSION_RESULT_SELECTOR = '[data-role="pokemon-oldest-version-result"]';
var buildOldestVersionEndpoint = function buildOldestVersionEndpoint(postId) {
  return "/?rest_route=/pokedex/v1/pokemon/".concat(postId, "/oldest-version");
};
var showOldestVersionResult = function showOldestVersionResult(resultElement, payload) {
  var versionId = payload.oldest_version_id;
  var versionName = '' !== payload.oldest_version_name ? payload.oldest_version_name : 'Unknown';
  var pokedexNumber = payload.oldest_pokedex_number;
  resultElement.textContent = "Oldest version ID: ".concat(versionId, " - Name: ").concat(versionName, " - Pokedex: ").concat(pokedexNumber);
  resultElement.classList.remove('d-none');
};
var bindOldestVersionButton = function bindOldestVersionButton() {
  var buttonElement = document.querySelector(OLDEST_VERSION_BUTTON_SELECTOR);
  var resultElement = document.querySelector(OLDEST_VERSION_RESULT_SELECTOR);
  if (null === buttonElement || null === resultElement) {
    return;
  }
  buttonElement.addEventListener('click', /*#__PURE__*/_asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee() {
    var _buttonElement$datase;
    var postId, endpoint, response, payload, _t;
    return _regenerator().w(function (_context) {
      while (1) switch (_context.p = _context.n) {
        case 0:
          postId = Number.parseInt((_buttonElement$datase = buttonElement.dataset.postId) !== null && _buttonElement$datase !== void 0 ? _buttonElement$datase : '', 10);
          if (!(false === Number.isInteger(postId) || 1 > postId)) {
            _context.n = 1;
            break;
          }
          return _context.a(2);
        case 1:
          buttonElement.disabled = true;
          _context.p = 2;
          endpoint = buildOldestVersionEndpoint(postId);
          _context.n = 3;
          return fetch(endpoint, {
            method: 'GET',
            headers: {
              Accept: 'application/json'
            }
          });
        case 3:
          response = _context.v;
          if (!(false === response.ok)) {
            _context.n = 4;
            break;
          }
          buttonElement.disabled = false;
          return _context.a(2);
        case 4:
          _context.n = 5;
          return response.json();
        case 5:
          payload = _context.v;
          if (!(false === Number.isInteger(payload.oldest_version_id) || false === Number.isInteger(payload.oldest_pokedex_number))) {
            _context.n = 6;
            break;
          }
          buttonElement.disabled = false;
          return _context.a(2);
        case 6:
          showOldestVersionResult(resultElement, payload);
          buttonElement.classList.add('d-none');
          _context.n = 8;
          break;
        case 7:
          _context.p = 7;
          _t = _context.v;
          buttonElement.disabled = false;
        case 8:
          return _context.a(2);
      }
    }, _callee, null, [[2, 7]]);
  })));
};
document.addEventListener('DOMContentLoaded', bindOldestVersionButton);


/***/ },

/***/ "./src/ts/theme.ts"
/*!*************************!*\
  !*** ./src/ts/theme.ts ***!
  \*************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _archive_pokemon_filter__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./archive-pokemon-filter */ "./src/ts/archive-pokemon-filter.ts");
/* harmony import */ var _single_pokemon_oldest_version__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./single-pokemon-oldest-version */ "./src/ts/single-pokemon-oldest-version.ts");
/* harmony import */ var _pokemon_random__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./pokemon-random */ "./src/ts/pokemon-random.ts");
/* harmony import */ var _pokemon_random_from_pokeapi__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ./pokemon-random-from-pokeapi */ "./src/ts/pokemon-random-from-pokeapi.ts");





/***/ },

/***/ "./src/sass/theme.scss"
/*!*****************************!*\
  !*** ./src/sass/theme.scss ***!
  \*****************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ }

/******/ 	});
/************************************************************************/
/******/ 	// The module cache
/******/ 	var __webpack_module_cache__ = {};
/******/ 	
/******/ 	// The require function
/******/ 	function __webpack_require__(moduleId) {
/******/ 		// Check if module is in cache
/******/ 		var cachedModule = __webpack_module_cache__[moduleId];
/******/ 		if (cachedModule !== undefined) {
/******/ 			return cachedModule.exports;
/******/ 		}
/******/ 		// Check if module exists (development only)
/******/ 		if (__webpack_modules__[moduleId] === undefined) {
/******/ 			var e = new Error("Cannot find module '" + moduleId + "'");
/******/ 			e.code = 'MODULE_NOT_FOUND';
/******/ 			throw e;
/******/ 		}
/******/ 		// Create a new module (and put it into the cache)
/******/ 		var module = __webpack_module_cache__[moduleId] = {
/******/ 			// no module.id needed
/******/ 			// no module.loaded needed
/******/ 			exports: {}
/******/ 		};
/******/ 	
/******/ 		// Execute the module function
/******/ 		__webpack_modules__[moduleId](module, module.exports, __webpack_require__);
/******/ 	
/******/ 		// Return the exports of the module
/******/ 		return module.exports;
/******/ 	}
/******/ 	
/******/ 	// expose the modules object (__webpack_modules__)
/******/ 	__webpack_require__.m = __webpack_modules__;
/******/ 	
/************************************************************************/
/******/ 	/* webpack/runtime/chunk loaded */
/******/ 	(() => {
/******/ 		var deferred = [];
/******/ 		__webpack_require__.O = (result, chunkIds, fn, priority) => {
/******/ 			if(chunkIds) {
/******/ 				priority = priority || 0;
/******/ 				for(var i = deferred.length; i > 0 && deferred[i - 1][2] > priority; i--) deferred[i] = deferred[i - 1];
/******/ 				deferred[i] = [chunkIds, fn, priority];
/******/ 				return;
/******/ 			}
/******/ 			var notFulfilled = Infinity;
/******/ 			for (var i = 0; i < deferred.length; i++) {
/******/ 				var [chunkIds, fn, priority] = deferred[i];
/******/ 				var fulfilled = true;
/******/ 				for (var j = 0; j < chunkIds.length; j++) {
/******/ 					if ((priority & 1 === 0 || notFulfilled >= priority) && Object.keys(__webpack_require__.O).every((key) => (__webpack_require__.O[key](chunkIds[j])))) {
/******/ 						chunkIds.splice(j--, 1);
/******/ 					} else {
/******/ 						fulfilled = false;
/******/ 						if(priority < notFulfilled) notFulfilled = priority;
/******/ 					}
/******/ 				}
/******/ 				if(fulfilled) {
/******/ 					deferred.splice(i--, 1)
/******/ 					var r = fn();
/******/ 					if (r !== undefined) result = r;
/******/ 				}
/******/ 			}
/******/ 			return result;
/******/ 		};
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/hasOwnProperty shorthand */
/******/ 	(() => {
/******/ 		__webpack_require__.o = (obj, prop) => (Object.prototype.hasOwnProperty.call(obj, prop))
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/make namespace object */
/******/ 	(() => {
/******/ 		// define __esModule on exports
/******/ 		__webpack_require__.r = (exports) => {
/******/ 			if(typeof Symbol !== 'undefined' && Symbol.toStringTag) {
/******/ 				Object.defineProperty(exports, Symbol.toStringTag, { value: 'Module' });
/******/ 			}
/******/ 			Object.defineProperty(exports, '__esModule', { value: true });
/******/ 		};
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/jsonp chunk loading */
/******/ 	(() => {
/******/ 		// no baseURI
/******/ 		
/******/ 		// object to store loaded and loading chunks
/******/ 		// undefined = chunk not loaded, null = chunk preloaded/prefetched
/******/ 		// [resolve, reject, Promise] = chunk loading, 0 = chunk loaded
/******/ 		var installedChunks = {
/******/ 			"/js/theme": 0,
/******/ 			"css/theme": 0
/******/ 		};
/******/ 		
/******/ 		// no chunk on demand loading
/******/ 		
/******/ 		// no prefetching
/******/ 		
/******/ 		// no preloaded
/******/ 		
/******/ 		// no HMR
/******/ 		
/******/ 		// no HMR manifest
/******/ 		
/******/ 		__webpack_require__.O.j = (chunkId) => (installedChunks[chunkId] === 0);
/******/ 		
/******/ 		// install a JSONP callback for chunk loading
/******/ 		var webpackJsonpCallback = (parentChunkLoadingFunction, data) => {
/******/ 			var [chunkIds, moreModules, runtime] = data;
/******/ 			// add "moreModules" to the modules object,
/******/ 			// then flag all "chunkIds" as loaded and fire callback
/******/ 			var moduleId, chunkId, i = 0;
/******/ 			if(chunkIds.some((id) => (installedChunks[id] !== 0))) {
/******/ 				for(moduleId in moreModules) {
/******/ 					if(__webpack_require__.o(moreModules, moduleId)) {
/******/ 						__webpack_require__.m[moduleId] = moreModules[moduleId];
/******/ 					}
/******/ 				}
/******/ 				if(runtime) var result = runtime(__webpack_require__);
/******/ 			}
/******/ 			if(parentChunkLoadingFunction) parentChunkLoadingFunction(data);
/******/ 			for(;i < chunkIds.length; i++) {
/******/ 				chunkId = chunkIds[i];
/******/ 				if(__webpack_require__.o(installedChunks, chunkId) && installedChunks[chunkId]) {
/******/ 					installedChunks[chunkId][0]();
/******/ 				}
/******/ 				installedChunks[chunkId] = 0;
/******/ 			}
/******/ 			return __webpack_require__.O(result);
/******/ 		}
/******/ 		
/******/ 		var chunkLoadingGlobal = self["webpackChunkpokedex_theme"] = self["webpackChunkpokedex_theme"] || [];
/******/ 		chunkLoadingGlobal.forEach(webpackJsonpCallback.bind(null, 0));
/******/ 		chunkLoadingGlobal.push = webpackJsonpCallback.bind(null, chunkLoadingGlobal.push.bind(chunkLoadingGlobal));
/******/ 	})();
/******/ 	
/************************************************************************/
/******/ 	
/******/ 	// startup
/******/ 	// Load entry module and return exports
/******/ 	// This entry module depends on other loaded chunks and execution need to be delayed
/******/ 	__webpack_require__.O(undefined, ["css/theme"], () => (__webpack_require__("./src/ts/theme.ts")))
/******/ 	var __webpack_exports__ = __webpack_require__.O(undefined, ["css/theme"], () => (__webpack_require__("./src/sass/theme.scss")))
/******/ 	__webpack_exports__ = __webpack_require__.O(__webpack_exports__);
/******/ 	
/******/ })()
;
//# sourceMappingURL=theme.js.map