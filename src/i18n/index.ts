import pt from "./pt.json";
import en from "./en.json";

export const languages = {
  pt: "Português",
  en: "English",
} as const;

export type Lang = keyof typeof languages;

export const defaultLang: Lang = "pt";

const dictionaries: Record<Lang, unknown> = { pt, en };

export function isLang(value: string | undefined): value is Lang {
  return value !== undefined && value in languages;
}

// Busca "hero.tagline" dentro do dicionario. Se a chave nao existir no
// idioma pedido, cai para o portugues; se nao existir em nenhum, devolve a chave.
function lookup(dict: unknown, key: string): string | undefined {
  let current: unknown = dict;
  for (const part of key.split(".")) {
    if (typeof current !== "object" || current === null) return undefined;
    current = (current as Record<string, unknown>)[part];
  }
  return typeof current === "string" ? current : undefined;
}

export function useTranslations(lang: Lang) {
  return function t(key: string): string {
    return (
      lookup(dictionaries[lang], key) ??
      lookup(dictionaries[defaultLang], key) ??
      key
    );
  };
}
