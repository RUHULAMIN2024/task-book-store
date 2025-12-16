import { useEffect, useState } from "react";
import { Link } from "react-router-dom";

function PostsList() {
  const [listData, setListData] = useState([]);
  const { ajax_url, nonce } = ajaxData || {};

  const getList = () => {
    const url = `${ajax_url}?action=bs_get_list&nonce=${nonce}`;

    fetch(url)
      .then((response) => response.json())
      .then((response) => {
        if (response.success) {
          setListData(response.data || []);
        }
      });
  };

  useEffect(() => {
    getList();
  }, []);

  const onDelete = (id) => {
    const sure = confirm("Are you sure? You want to delete this item");

    if (!sure) return;

    fetch(ajax_url, {
      method: "POST",
      body: new URLSearchParams({
        action: "bs_delete_item",
        nonce,
        id,
      }),
    })
      .then((response) => response.json())
      .then((response) => {
        if (response.success) {
          getList();
        }
      });
  };

  return (
    <div className="bs-table-wrapper">
      <table className="wp-list-table widefat fixed striped table-view-list">
        <thead>
          <tr>
            <th width="60">ID</th>
            <th>Book Name</th>
            <th width="140">Publish Year</th>
            <th width="160">Created At</th>
            <th width="160">Action</th>
          </tr>
        </thead>

        <tbody>
          {listData.length === 0 && (
            <tr>
              <td colSpan="5">No books found</td>
            </tr>
          )}

          {listData.map((item) => {
            const { id, book_name, publish_year, created_at } = item;

            return (
              <tr key={id}>
                <td>{id}</td>
                <td>{book_name}</td>
                <td>{publish_year}</td>
                <td>{created_at}</td>
                <td>
                  <Link to={`/edit/${id}`} className="button button-secondary">
                    Edit
                  </Link>
                  &nbsp;
                  <button
                    className="button button-link-delete"
                    onClick={() => onDelete(id)}
                  >
                    Delete
                  </button>
                </td>
              </tr>
            );
          })}
        </tbody>
      </table>
    </div>
  );
}

export default PostsList;
