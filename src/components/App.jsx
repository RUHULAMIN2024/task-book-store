import { Link, Outlet } from "react-router-dom";

const App = () => {
  return (
    <div className="wrap">
      <div class="bs-header">
        <h1> Book Store </h1>
        <Link to="/add" className="button button-primary">
          Add New Post
        </Link>
      </div>
      <Outlet />
    </div>
  );
};

export default App;
