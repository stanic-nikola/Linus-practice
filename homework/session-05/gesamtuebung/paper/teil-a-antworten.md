# Teil A: Papier (Antworten von Linus, diktiert, nicht korrigiert)

## A

Die Daten des Formulars, die per POST-Request abgesendet werden, befinden sich im HTTP-Body.

station: "Weststation"
feinstaub: 390ppm

## B

```css
body ul #stadt {
  background-color: lightgray;
}
#land,
#stadt {
  color: red;
}
body ul #land {
  padding: 5px;
}
```

## C

Der Browser schickt die Eingabedaten an den Webserver/Apache, der an den PHP-Interpreter, dann wieder zurück.

## D

Das Ausführungsmodell in JavaScript hat eine vorgegebene Reihenfolge: Als Erstes werden direkt ausführbare Befehle ausgeführt und die nicht direkt ausführbaren Befehle auf die Seite gelegt und später ausgeführt.

Eine Race Condition entsteht, wenn zwei Threads gleichzeitig auf dieselbe Variable zugreifen. Das löst man entweder mit einem const oder einem Lock. Das heißt, dass der zweite Thread erst auf die Variable zugreifen kann, wenn der erste Thread sie freigegeben hat.
