import './bootstrap';

import React from "react";
import { createRoot } from "react-dom/client";
import FnBApp from "./components/FnBApp.jsx";

if (document.getElementById("fnb-dashboard")) {
	createRoot(document.getElementById("fnb-dashboard")).render(<FnBApp />);
}
