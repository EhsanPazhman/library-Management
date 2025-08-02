<div id="add-borrow-modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Add Borrow</h2>
            <a href="#" class="close-modal">&times;</a>
        </div>
        <form action="/dashboard/add/borrow" method="POST">
            <div class="form-group">
                <input name="user_id" id="user_id" value="<?= $_SESSION['user']['id'] ?>">
            </div>
            <div class="form-group">
                <div class="head">
                    <div class="search-box">
                        <label for="book_id_search">Search Book</label>
                        <input type="text" id="book_id_search" name="book_title" placeholder="Type book title...">
                        <div class="clear"></div>
                        <div class="search-results" style="display: none">
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label for="borrow-date">Borrow Date</label>
                <input type="date" id="borrow-date" name="borrow_date" required>
            </div>
            <div class="form-group">
                <label for="due-date">Return Date</label>
                <input type="date" id="due-date" name="return_date" required>
            </div>
            <div class="form-group">
                <label for="status">Status</label>
                <select name="status" id="status" required>
                    <option value="borrowed">Borrowed</option>
                    <option value="returned">Returned</option>
                </select>
            </div>
            <div class="form-actions">
                <a href="#" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Add Borrow</button>
            </div>
        </form>
    </div>
</div>
<script src="<?= asset_url('js/jquery.min.js') ?>"></script>
<style>
    .head {
        width: 100%;
        top: 30px;
        z-index: 999;
    }

    .head #book_id_search {
        margin-right: 50px;
        border: 1px solid #d8d6d2;
        border-radius: 5px;
        font-size: 24px;
        font-weight: 500;
        line-height: 10px;
        padding: 10px 20px;
        opacity: 0.9;
        outline: 0;
        width: 449px;
    }

    .search-box {
        width: fit-content;
    }

    .clear {
        clear: both;
    }

    .search-results {
        margin: -3px 50px 0 0;
        background: rgba(255, 255, 255, 0.9);
        padding: 10px 12px;
        border-radius: 0 0 10px 10px;
        border: 1px solid #d9d7d4;
    }

    .result-item {
        padding: 10px 5px;
        border-bottom: 0px solid #f2f2f2;
        max-width: 449px;
    }

    .result-item:hover {
        background: #f2f2f2;
        cursor: pointer;
    }

    .result-item span.book-name {
        background: #149999;
        color: #fff;
        padding: 0px 7px 2px 7px;
        border-radius: 3px;
        font-size: 13px;
    }

    .result-item span,
    .result-item a {
        display: inline-block;
    }

    .result-item span.book-name {
        background: #149999;
        color: #fff;
        padding: 0px 7px 2px 7px;
        border-radius: 3px;
        font-size: 13px;
    }

    .result-item span.book-writer {
        font-size: 15px;
    }

    .search-results a {
        text-decoration: none;
        color: #333;
    }

    .autocomplete-list {
        border: 1px solid #ccc;
        max-height: 150px;
        overflow-y: auto;
        position: absolute;
        background: white;
        width: 100%;
        z-index: 100;
    }

    .autocomplete-list div {
        padding: 8px;
        cursor: pointer;
    }

    .autocomplete-list div:hover {
        background-color: #eee;
    }
</style>
<script>
    $(document).ready(function() {
        $('#book_id_search').keyup(function() {
            const input = $(this);
            const searchResult = $('.search-results')
            searchResult.html('searching......');
            $.ajax({
                url: "/dashboard/searchBook",
                method: "POST",
                data: {
                    keyword: input.val()
                },
                success: function(response) {
                    searchResult.slideDown().html(response);
                }
            });
        });
    });
    document.addEventListener("DOMContentLoaded", function() {
        const books = <?= json_encode($books) ?>;
        const bookInput = document.getElementById("book_id_search");
        const bookList = document.getElementById("book-list");
        const bookHidden = document.getElementById("book_id");
        bookInput.addEventListener("input", function() {
            const value = this.value.toLowerCase();
            bookList.innerHTML = "";
            if (value.length < 1) return;
            const filtered = books.filter(book => book.title.toLowerCase().includes(value));
            filtered.forEach(book => {
                const div = document.createElement("div");
                div.textContent = book.title;
                div.dataset.id = book.id;
                bookList.appendChild(div);
                div.addEventListener("click", function() {
                    bookInput.value = this.textContent;
                    bookHidden.value = this.dataset.id;
                    bookList.innerHTML = "";
                });
            });
        });
        document.addEventListener("click", function(e) {
            if (!bookList.contains(e.target) && e.target !== bookInput) {
                bookList.innerHTML = "";
            }
        });
    });
</script>