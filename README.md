<picture>
  <source media="(prefers-reduced-motion: reduce)" srcset="media/sudan-native.jpg">
  <img src="media/sudan-native.gif" alt="Draft an invitation in English, refine it in Sudanese Arabic and Franco, then ask for the gist of two emails with Gmail connected.">
</picture>

**[Open in Claude](https://claude.ai/customize/plugins/id/3a3d3989-667f-41c6-93c8-7034b653cf71%40anthropic-plugin-directory)** · [Website](https://sudan-native.ibrahimomer.net/) · [Privacy](https://sudan-native.ibrahimomer.net/privacy) · [Terms](https://sudan-native.ibrahimomer.net/terms) · [Support](mailto:i2pacg@gmail.com)

## Install

In Claude, choose **Add**. For dictionary lookups, choose **Connect** beside **sudan-native**, check the address and choose **Continue**. Keep **No sign-in** selected, scroll down and choose **Add**.

![Claude setup from Add through Connect, Continue and No sign-in to Connected.](media/setup.gif)

In Claude Code:

```text
/plugin install sudan-native --marketplace i2pacg/sudan-native
```

## How to use it

Just speak Sudanese, at any point, in Arabic or Latin letters. When you want the gist of a long answer, a message or a document, say «من الآخر».

Ask what «ساي» means in «زعلت ساي» and how it changes in «دي قهوة ساي». With the dictionary connected, your assistant can look up the expression and explain it in context.

![Two chats. In one, a question in Latin letters gets a Sudanese answer about tea for guests. In the other, «من الآخر» gets a short Sudanese summary of two emails.](media/conversations.jpg)

Your assistant may connect to the dictionary at startup. For a lookup, it sends just the word or phrase. The dictionary keeps no search history. You can disconnect it and keep chatting in Sudanese. See [privacy](https://sudan-native.ibrahimomer.net/privacy) for connection logs.

## Just the dictionary

To look up words without the plugin, add a custom connector in Claude with this address. There is nothing to sign in to.

```text
https://sudan-native.ibrahimomer.net/mcp
```

Then ask, for example, "What does «خشمو خفيف» mean in Sudanese Arabic?" If a word in Latin letters isn't found, try it in Arabic letters. The [dictionary guide](https://sudan-native.ibrahimomer.net/dictionary) has each step. The plugin already includes the dictionary.

For noncommercial use only, including what you make with it.

Made by [Ibrahim Omer](https://ibrahimomer.net).
