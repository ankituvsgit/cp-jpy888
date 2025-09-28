/*!*********************************************!*\
  !*** ./src/admin/js/ilj-keywords-editor.js ***!
  \*********************************************/
jQuery(function ($) {
  // Debounce the events emitted from select2 input, to prevent multiple ajax calls.
  function debounce(func, delay) {
    var timeout_id;
    return function () {
      var context = this;
      var args = arguments;
      clearTimeout(timeout_id);
      timeout_id = setTimeout(function () {
        func.apply(context, args);
      }, delay);
    };
  }
  $('.ilj-keywords-editor-select-box').ilj_select2({
    minimumResultsForSearch: 10,
    width: '50%',
    tags: true,
    tokenSeparators: [',']
  });
  var handle_option_change = debounce(function (e) {
    var selected_values = [];
    $(e.currentTarget).find('option:selected').each(function () {
      selected_values.push($(this).val());
    });
    /**
     * The current version of select2 loses focus when the option is selected, so we need to
     * set focus on search field again.
     * @see https://github.com/select2/select2/issues/5185
     */
    $(e.currentTarget).next('.ilj-select2-container').find('.ilj-select2-search__field').focus();
    var spinner = $(e.currentTarget).closest('tr').find('.spinner');
    spinner.addClass('is-active');
    $.ajax({
      url: $(e.currentTarget).data('iljSaveUrl'),
      type: 'POST',
      data: {
        keywords: selected_values
      }
    }).always(function () {
      spinner.removeClass('is-active');
    });
  }, 100);
  $('.ilj-keywords-editor-select-box').on('select2:select select2:unselect', handle_option_change);
});
