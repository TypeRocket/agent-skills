# Handle visitor content and attachments

## Message fields and rich text

Use TypeRocket’s `tr_validator()` or a typed HTTP Fields class on the server for required values, types, lengths, and email rules. Shape-check the payload first. Apply sanitization separately before saving or forwarding it. TypeRocket’s Request gives you unslashed values.

- Use `sanitize_text_field()` for single-line text and `sanitize_textarea_field()` for plain multiline messages, then validate the sanitized values. Escape plain text at output with `esc_html()` or `esc_textarea()` as appropriate. Use context-specific encoding for attributes, URLs, and JSON.
- For a contact message that supports formatting, prefer a small WYSIWYG toolbar for paragraphs, emphasis, and lists. Keep the message area full width. For one static editor, check TypeRocket’s `$form->wpEditor('Message')` field and its `options` setting. Set `media_buttons` and `quicktags` to `false`. If the page can render multiple copies or move the editor in the DOM, verify the editor lifecycle first. A plain textarea works for a plain-text inbox and as the fallback.
- Apply a form-specific `wp_kses()` allowlist before saving even when the editor’s toolbar is restricted. For a basic formatted message, allow paragraphs, line breaks, bold, italic, and lists with no attributes. Keep iframes, embeds, scripts, inline styles, and event handlers outside the allowlist. If links are required, explicitly allow their attributes and safe schemes. Avoid shortcode and embed expansion on visitor-submitted messages.
- Check required and length rules against the sanitized message’s visible text, so markup alone cannot satisfy them. Also bound the raw request size. Keep the sanitized HTML for rich rendering. Apply the same allowlist at render time in staff views, notifications, and when loading older messages. Treat values shown to staff with the same escaping rules as public output.

[TypeRocket fields](https://typerocket.com/docs/v7/field-types/) · [WordPress editor](https://developer.wordpress.org/reference/functions/wp_editor/) · [WordPress KSES](https://developer.wordpress.org/reference/functions/wp_kses/) · [Escaping output](https://developer.wordpress.org/apis/security/escaping-data/)

## File uploads

Ask whether attachments are needed and agree on allowed formats, size and count limits, who may retrieve them, and retention before enabling uploads. Explain that accepting files adds a separate storage and security workflow. A MIME or extension check alone cannot establish that a file is safe.

1. Use TypeRocket’s `$form->fileUpload()` for the multipart field and read the files with the request’s `getDataFiles()`. The field renders an input. The controller still owns verification, handling, and storage. Treat the browser’s accept filter as a hint.
2. Verify request authorization as appropriate, rate limits, upload errors, the uploaded file origin, and size and count limits. Use a minimal extension and server-detected content-type allowlist and reject mismatches or active/executable formats. Check PHP and web server request limits, including total POST size. Consider scanning or quarantine for higher-risk files before staff can download them.
3. Generate storage names on the server and keep private attachments outside public and executable directories. Keep original names as display metadata only. Store references in the inquiry, require staff authorization on downloads, and serve them as attachments with the intended type. A public Media Library URL is unsuitable for confidential submissions. Clean up temporary or orphaned files after errors and follow the inquiry’s retention policy.
4. Test accepted and rejected uploads with benign fixtures, including a wrong format and oversized file. Verify error handling, private access, and cleanup.

[WordPress file type checks](https://developer.wordpress.org/reference/functions/wp_check_filetype_and_ext/) · [OWASP file upload guidance](https://cheatsheetseries.owasp.org/cheatsheets/File_Upload_Cheat_Sheet.html)
