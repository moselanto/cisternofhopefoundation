# NEXT-STEPS.md - open items (updated 31 Dec 2026)

Update this file whenever an item is done or a new one appears. Done items move to `docs/WORK-LOG.md`.

| # | Item | Who | Why it matters |
| --- | --- | --- | --- |
| 1 | Install and set up the **Two Factor** plugin for both admin accounts (justus, moses). | Moses (with Pastor Justus) | Both accounts are Administrators with password-only login. |
| 2 | Turn on **two-factor authentication on Paystack** (Profile -> Two-factor Auth) for every Paystack user. | Moses, Pastor Justus | Paystack 2FA is currently disabled for Moses. |
| 3 | Switch **Hope Market (WooCommerce -> Payments -> Paystack)** from Test mode to Live with the live keys. | Moses | Shop orders are not taking real money while in Test mode. Donations are separate and already live. |
| 4 | Create a **monthly giving plan** in Paystack and paste its plan code into Foundation -> Giving. | Moses | Without it the form offers one-off gifts only. |
| 5 | Theme 15.3.3: show the Registration No. card on the live (Elementor) Contact page (already in the repo); centre the last Programmes card on the live (page-blocks) Programmes page, and decide which phone-width fixes from the 1 Jan 2027 390px review to apply. | Ray (with Moses) | 15.3.1 centring targeted `#programme-list`, which the live page does not use. |
| 6 | Confirm the **Paystack settlement bank account** (bank name + last four digits). | Pastor Justus (account owner) | Moses's Paystack role cannot view bank or payout settings. |
| 7 | Check a **webhook delivery** shows HTTP 200 in Paystack after the next real gift. | Moses | Delivery history was not visible during the 31 Dec check. |
| 8 | Optional: delete the old server backups once 15.2.0 has run cleanly for a while (`cohf-child-backup-14.21.0.zip`, `cohf-child-backup-15.0.1.zip`). | Moses | Each is ~33 MB of disk space. |
| 9 | Optional: update the handover manual (v1.3) to cover the new Support page, the cover-fee option and the Donation details box. | Moses | Keeps the staff guide in line with the live page. |
| 10 | Board Treasurer: keep "Christabel Khavere – Board Treasurer" (Board) and "Christabel Sagali" (Management) exactly as they are for now. The Foundation is still choosing who will take the Board role; update the website Leadership entry and the profile once they confirm. | Waiting on the Foundation |
