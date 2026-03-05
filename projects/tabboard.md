## Abstract
Too many tabs? Not enough brain space? TabBoard is a tiny Chrome Extension that acts as a visual bookmarking system specifically designed for "tabs you want to keep open but don't need right now."

## Why I Built It
I have a terrible habit of keeping 50+ tabs open across multiple windows. Standard bookmarking feels too permanent—like filing something away in a cabinet I'll never open again. I needed a middle ground: a place to temporarily stash tabs in a highly visual way.

## Implementation Notes
This extension uses:
* The native Chrome Tabs & Windows APIs
* Simple vanilla JS (no framework overhead)
* CSS Grid for the visual layout

```javascript
// Quick snippet from the background worker
chrome.tabs.query({currentWindow: true}, function(tabs) {
  const stashedTabs = tabs.map(t => ({
      title: t.title,
      url: t.url,
      icon: t.favIconUrl
  }));
  saveToStorage(stashedTabs);
});
```

## Future Ideas
Eventually, I'd like to add the ability to share a "board" of tabs with other people as a simple JSON export or public link.
