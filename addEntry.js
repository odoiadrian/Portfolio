document.addEventListener("DOMContentLoaded", function () {
    const clearBtn = document.getElementById("clearBtn");
    const form = document.querySelector("form");

    clearBtn.addEventListener("click", function () {
        form.reset();
    });
});

document.addEventListener("DOMContentLoaded", function () {

    const form = document.querySelector("form");
    const title = document.getElementById("title");
    const post = document.getElementById("post");

    form.addEventListener("submit", function (event) {

        title.addEventListener("input", function () {
            title.classList.remove("error");
        });

        post.addEventListener("input", function () {
            post.classList.remove("error");
        });

        let valid = true;
        title.classList.remove("error");
        post.classList.remove("error");

        if (title.value.trim() === "") {
            title.classList.add("error");
            valid = false;
        }

        if (post.value.trim() === "") {
            post.classList.add("error");
            valid = false;
        }

        if (!valid) {
            event.preventDefault();
        }

    });

});