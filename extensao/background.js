chrome.runtime.onInstalled.addListener(() => {
});

chrome.runtime.onMessage.addListener((request, sender, sendResponse) => {
    if (request.action === 'syncData') {
        sendResponse({ success: true });
    }
    
    return true;
});
