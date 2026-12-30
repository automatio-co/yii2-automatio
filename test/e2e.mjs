// Works the extension in a real Yii 2 app with a real browser. See .github/workflows/tests.yml.
import assert from "node:assert/strict";
import { chromium } from "playwright";
import { checkDesk } from "../automatio-php/testing/desk-check.mjs";

const base = process.env.SITE ?? "http://127.0.0.1:8080";
const browser = await chromium.launch();
let page;

async function signIn(name) {
  page = await (await browser.newContext({ viewport: { width: 1280, height: 900 } })).newPage();
  page.on("pageerror", (error) => console.log("page error:", error.message.slice(0, 300)));
  await page.goto(`${base}/index.php?r=site/login`);
  await page.locator("#loginform-username").fill(name);
  await page.locator("#loginform-password").fill(name);
  await page.locator('#login-form button[type="submit"]').click();
  await page.waitForURL((url) => !url.search.includes("login"));
  return page;
}

const desk = `${base}/index.php?r=research/desk`;
const form = { do: "read", text: "https://example.com" };

try {
  const editor = await signIn("admin");
  await editor.goto(`${base}/index.php?r=research/index`);
  const saved = await checkDesk(editor, { shot: "shots/panel.png" });
  assert.match(saved.message, /Saved as a draft/);
  await editor.goto(saved.url);
  await editor.getByText("moves heat instead").first().waitFor();
  await editor.goto(`${base}/index.php?r=research/index&lang=de`);
  await editor.getByRole("button", { name: "Starten" }).waitFor();
  await editor.screenshot({ path: "shots/german.png" });

  // With the cookies of the person, but without the token of the page.
  assert.equal((await editor.request.post(desk, { form })).status(), 400);
  assert.equal((await editor.request.get(desk)).status(), 405);

  const reader = await signIn("demo");
  assert.equal((await reader.request.get(`${base}/index.php?r=research/index`)).status(), 403);
  assert.equal((await reader.request.post(desk, { form })).status(), 403);
  console.log("The extension works in Yii 2.");
} catch (error) {
  await page?.screenshot({ path: "shots/error.png" }).catch(() => {});
  throw error;
} finally {
  await browser.close();
}
