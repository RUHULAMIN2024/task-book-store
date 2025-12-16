
import { createRoot } from "@wordpress/element";
import "./index.css";
import { RouterProvider } from 'react-router-dom';
import { router } from './router';

document.addEventListener("DOMContentLoaded", () => {
    const doc = document.getElementById("root");
    if (doc) {
        const root = createRoot(doc);

        root.render(<RouterProvider router={router} />);
    }
})