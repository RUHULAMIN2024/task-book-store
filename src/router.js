import { createHashRouter } from 'react-router-dom';
import App from './components/App';
import PostsList from './components/PostsList';
import AddPost from './components/AddPost';
import UpdatePost from './components/UpdatePost';

export const router = createHashRouter([
    {
        path: "/",
        element: <App />,
        children: [
            {
                path: "/",
                element: <PostsList />
            },
            {
                path: "/add",
                element: <AddPost />
            },
            {
                path: "/edit/:postId",
                element: <UpdatePost />
            },

        ]
    }
])