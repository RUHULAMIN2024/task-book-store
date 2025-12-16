import { useNavigate } from "react-router-dom";

function AddPost() {
  const navigate = useNavigate();
  const { ajax_url, nonce } = ajaxData || {};

  const onFormSubmit = (event) => {
    event.preventDefault();

    const formValues = new FormData(event.target);
    formValues.append("action", "bs_save_values");
    formValues.append("nonce", nonce);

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
                required
              />
            </td>
          </tr>
        </tbody>
      </table>

      <p>
        <input type="submit" className="button button-primary" value="Submit" />
      </p>
    </form>
  );
}

export default AddPost;
