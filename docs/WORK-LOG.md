# WORK-LOG.md - what was done on the Cistern of Hope Foundation website

Plain-language record of every piece of work on the live site, its admin, Paystack and the handover
documents, newest first. Theme code changes are also in the changelog in `ARCHITECTURE.md`;
security changes are also in `SECURITY-AUDIT.md`; open items are in `docs/NEXT-STEPS.md`.

**Rule:** every change (code release, WordPress admin setting, plugin install or removal, Paystack or
WooCommerce setting, document sent to the Foundation) gets an entry here in the same commit or
straight after it. See rule 15 in `AGENTS.md`.

| Date | Area | What was done | Result / where it is |
| --- | --- | --- | --- |
| 31 Dec 2026 | Records | Added this work log, `docs/NEXT-STEPS.md`, the handover manual v1.2 (Word + PDF), the Paystack setup guide and the manual build script (`scripts/handover/build_manual.py`) to the repo. Added the standing record-keeping rule (rule 15) to `AGENTS.md`. | Repo is now the single record of the project. |
| 31 Dec 2026 | Theme 15.2.0 (live) | **Support Our Work redesign.** New "Make a donation" card (Secure payment badge, six amounts, custom amount from KES 50, support area, name/email/phone, optional cover-fee box adding ~3%, folded message/anonymous row, live total on the gold button, M-PESA/VISA/Mastercard badges). Left column: "How giving works" steps, "Your gift is in safe hands", "Need help giving?" box. New "Questions about giving" section (8 FAQs). New read-only "Donation details" box on each donation record. | Installed through WP File Manager (patch `cohf-support-15.2.0.zip`); Support page rebuilt in Foundation -> Elementor. Verified live on desktop and mobile; button totals correct (KES 5,000 -> 5,150 with fee); a KES 100 Paystack window opened and was closed without paying. Commit `b87898d`. |
| 31 Dec 2026 | Server | Backup of theme 15.0.1 created before the 15.2.0 install. | `wp-content/themes/cohf-child-backup-15.0.1.zip` (32.81 MB). |
| 31 Dec 2026 | Plugins | WP File Manager installed for the 15.2.0 install, then deactivated and deleted. | Not installed. |
| 31 Dec 2026 | Payments check | Moses made two live test gifts. Both succeeded in Paystack and match WordPress exactly: **COH-0013** KES 130 M-Pesa (paid 16:02 EAT, third attempt after insufficient-balance and timeout failures) and **COH-0014** KES 100 card (paid 16:09 EAT, 3D Secure). Both "Where needed most". | Paystack account Approved and Live; live webhook `https://cisternofhopefoundation.org/wp-json/cohf/v1/paystack` matches Foundation -> Giving. |
| 31 Dec 2026 | Login / security check | Read-only review of WordPress and Paystack. Registration closed, default role Subscriber, 2 users (justus, moses), both Administrators. Paystack secret key is in `wp-config.php`. Two Factor plugin **not** installed. Paystack 2FA for Moses **disabled**. Hope Market WooCommerce Paystack in **Test mode**. No monthly plan in Paystack. Site timezone UTC. | Findings in `SECURITY-AUDIT.md` (31 Dec update); open items in `docs/NEXT-STEPS.md`. |
| 24 Dec 2026 | Handover | Pastor Justus acknowledged receipt of the handover manual. | - |
| 23 Dec 2026 | Handover manual v1.2 | Added Section 05 "Quick Guides: Everyday Updates" (partners, footer, news, events, donations, impact stories, video stories). Elementor guide moved to Section 07. 43 pages. Emailed to Pastor Justus (PDF). | `docs/handover/COHF_Website_Handover_Manual_v1.2.docx` / `.pdf`. |
| 22 Dec 2026 | Handover manual v1.0 -> v1.1 | First manual (v1.0), then v1.1 with the plugins table corrected to the 10 real plugins (Two Factor and LiteSpeed Cache noted as not installed). 37 pages. | Kept in the Town Content Library; v1.2 replaces both. |
| 22 Dec 2026 | Theme 15.0.1 (live) | **Header fit.** Foundation name overlapped the menu at 1440/1366/1180 and ran under the cart on phones; the top contact strip overflowed phones under 400px. Fixed in `ux-refinements.css`. Header and footer switched to the Elementor templates (one of each verified on Home and Support). WP File Manager removed after install. | Patch `cohf-header-fix-15.0.1.zip`; commit `5915c8e` (PR #4 closed with a note). |
| 22 Dec 2026 | Theme 15.0.0 (live) | **Elementor editing layer.** Elementor 4.4.4 installed; all 19 pages set up so staff can edit text and photos in Elementor. | Server backup `wp-content/themes/cohf-child-backup-14.21.0.zip` (32.68 MB); rollback patch `cohf-rollback-patch-14.21.0.zip` in the Content Library. Guide: `docs/ELEMENTOR.md`. |
| Dec 2026 | Paystack setup | Advice and a setup guide for going live: live secret key goes in `wp-config.php` as `COHF_PAYSTACK_SECRET_KEY`, live public key in Foundation -> Giving, webhook `https://cisternofhopefoundation.org/wp-json/cohf/v1/paystack`. | `docs/handover/COHF_Paystack_Setup_Guide.docx`. |

Earlier history (releases up to 14.21.0, October 2026) is in the `ARCHITECTURE.md` changelog and `SECURITY-AUDIT.md`.
