window.init = {};
window.init.id = (e) => document.getElementById(e);
window.init.create = (e) => document.createElement(e);
window.init.add_event = (element, event, handle) => element.addEventListener(event, handle);
