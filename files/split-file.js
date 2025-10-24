import fs from "fs";
import readline from "readline";
import path from "path";

const inputFile = "./words.csv"; // path to your original file
const linesPerFile = 10000; // how many lines per chunk
const outputDir = "./chunks"; // output folder for the smaller files

// Make sure output folder exists
if (!fs.existsSync(outputDir)) {
  fs.mkdirSync(outputDir);
}

let fileIndex = 1;
let lineCount = 0;
let writeStream = fs.createWriteStream(path.join(outputDir, `chunk_${fileIndex}.txt`));

const rl = readline.createInterface({
  input: fs.createReadStream(inputFile),
  crlfDelay: Infinity,
});

rl.on("line", (line) => {
  writeStream.write(line + "\n");
  lineCount++;

  if (lineCount >= linesPerFile) {
    writeStream.end();
    fileIndex++;
    lineCount = 0;
    writeStream = fs.createWriteStream(path.join(outputDir, `chunk_${fileIndex}.txt`));
  }
});

rl.on("close", () => {
  writeStream.end();
  console.log(`✅ Done! File split into ${fileIndex} chunk(s) of ~${linesPerFile} lines each.`);
});
