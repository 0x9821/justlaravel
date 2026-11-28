(() => {
  function filterDirectory(searchSelector        , rowSelector        , statusSelector        ) {
    const searchBox = document.querySelector                  (searchSelector);
    const emptyStatus = document.querySelector             (statusSelector);
    if (!searchBox || !emptyStatus) return;
    const directoryRows = Array.from(document.querySelectorAll             (rowSelector));
    function applyFilter() {
      const searchTerm = searchBox .value.trim().toLocaleLowerCase();
      let resultCount = 0;
      for (const directoryRow of directoryRows) {
        const matchesTerm = (directoryRow.textContent || '').toLocaleLowerCase().includes(searchTerm);
        directoryRow.hidden = !matchesTerm;
        if (matchesTerm) resultCount++;
      }
      emptyStatus .hidden = resultCount > 0;
    }
    searchBox.addEventListener('input', applyFilter);
    applyFilter();
  }

  filterDirectory('#page-filter', '[data-forge-page]', '#no-page-matches');
  filterDirectory('#record-filter', '[data-record-row]', '#no-record-matches');

  const editorForm = document.querySelector                 ('#page-editor');
  const sourceArea = document.querySelector                     ('#page-html');
  const sourcePanel = document.querySelector                    ('#markup-panel');
  const contentPanel = document.querySelector             ('#text-panel');
  const fieldContainer = document.querySelector             ('#text-fields');
  const fieldSearch = document.querySelector                  ('#text-filter');
  const moreButton = document.querySelector                   ('#more-fields');
  if (!editorForm || !sourceArea || !sourcePanel || !contentPanel || !fieldContainer || !fieldSearch || !moreButton) return;

  let parsedPage          ;
  let textNodes            = [];
  let pendingEdits = false;
  let visibleLimit = 20;

  function readSource() {
    parsedPage = new DOMParser().parseFromString(sourceArea .value, 'text/html');
    textNodes = Array.from(parsedPage.body.querySelectorAll('[data-cms]')).filter(contentNode =>
      contentNode.childNodes.length === 1 && contentNode.firstChild?.nodeType === Node.TEXT_NODE
      && !!contentNode.textContent?.trim()
    );
    pendingEdits = false;
  }

  function writeSource() {
    if (!pendingEdits) return;
    const serializer = new XMLSerializer();
    sourceArea .value = Array.from(parsedPage.childNodes, documentNode =>
      documentNode === parsedPage.documentElement ? parsedPage.documentElement.outerHTML : serializer.serializeToString(documentNode)
    ).join('\n');
    pendingEdits = false;
  }

  function showFields() {
    const searchTerm = fieldSearch .value.trim().toLocaleLowerCase();
    const matchedFields = textNodes.filter(contentNode =>
      (contentNode.localName + ' ' + contentNode.textContent).toLocaleLowerCase().includes(searchTerm)
    );
    fieldContainer .replaceChildren();
    if (!matchedFields.length) {
      const emptyMessage = document.createElement('p');
      emptyMessage.textContent = 'No text fields match your search.';
      emptyMessage.setAttribute('role', 'status');
      fieldContainer .append(emptyMessage);
    }
    for (const contentNode of matchedFields.slice(0, visibleLimit)) {
      const fieldLabel = document.createElement('label');
      fieldLabel.textContent = contentNode.localName.toUpperCase() + ' · ' + contentNode.getAttribute('data-cms');
      const fieldInput = document.createElement('textarea');
      fieldInput.rows = (contentNode.textContent || '').length > 100 ? 3 : 2;
      fieldInput.value = contentNode.textContent || '';
      fieldInput.addEventListener('input', () => {
        contentNode.textContent = fieldInput.value;
        pendingEdits = true;
      });
      fieldLabel.append(fieldInput);
      fieldContainer .append(fieldLabel);
    }
    moreButton .hidden = matchedFields.length <= visibleLimit;
  }

  readSource();
  if (textNodes.length) {
    sourcePanel.open = false;
    contentPanel.hidden = false;
    showFields();
  }
  fieldSearch.addEventListener('input', () => { visibleLimit = 20; showFields(); });
  moreButton.addEventListener('click', () => { visibleLimit += 20; showFields(); });
  sourcePanel.addEventListener('toggle', () => {
    if (sourcePanel.open) {
      writeSource();
      contentPanel.hidden = true;
    } else {
      readSource();
      contentPanel.hidden = textNodes.length === 0;
      showFields();
    }
  });
  editorForm.addEventListener('submit', writeSource);
})();
