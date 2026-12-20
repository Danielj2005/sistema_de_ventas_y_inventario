function get_url () {
    let url = document.location.pathname.split("/")[document.location.pathname.split("/").length - 1];
    return url;
};