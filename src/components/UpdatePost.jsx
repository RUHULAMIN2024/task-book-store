import { useEffect, useState } from "react";
import { useNavigate, useParams } from "react-router-dom";

function UpdatePost() {
  const [postData, setPostData] = useState({});
  const navigate = useNavigate();
  const { postId } = useParams();
  const { ajax_url, nonce } = ajaxData || {};

  // Get single book data
  useEffect(() => {
    const url = `${ajax_url}?action=bs_get_item&id=${postId}&nonce=${nonce}`;

    fetch(url)
      .then((response) => response.json())
      .then((response) => {
        if (response.success) {
          setPostData(response.data);
        }
      });
  }, []);

  // Update submit
  const onFormSubmit = (event) => {
    event.preventDefault();

    const formValues = new FormData(event.target);
    formValues.append("action", "bs_update_values");
    formValues.append("nonce", nonce);
    formValues.append("id", postId);

    fetch(ajax_url, {
      method: "POST",
      body: formValues,
    })
      .then((response) => response.json())
      .then((response) => {
        if (response.success) {
          navigate("/");
        }
      });
  };

  return (
    <form onSubmit={onFormSubmit}>
      <table className="form-table">
        <tbody>
          <tr>
            <th>
              <label>Book Name</label>
            </th>
            <td>
              <input
                type="text"
                className="regular-text widefat"
                name="book_name"
                defaultValue={postData?.book_name || ""}
                required
              />
            </td>
          </tr>

          <tr>
            <th>
              <label>Description</label>
            </th>
            <td>
              <textarea
                name="book_description"
                className="large-text"
                defaultValue={postData?.book_description || ""}
              ></textarea>
            </td>
          </tr>

          <tr>
            <th>
              <label>Publish Year</label>
            </th>
            <td>
              <input
                type="number"
                className="regular-text"
                name="publish_year"
                defaultValue={postData?.publish_year || ""}
                required
              />
            </td>
          </tr>
        </tbody>
      </table>

      <p>
        <input
          type="submit"
          className="button button-primary"
          value="Update Now"
        />
      </p>
    </form>
  );
}

export default UpdatePost;
