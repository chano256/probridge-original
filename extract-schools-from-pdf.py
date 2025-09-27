import fitz  # PyMuPDF
import json
import re

# Load the PDF file
pdf_path = "/Users/allanochan/Downloads/Private Secondary Schools Ug.pdf"
doc = fitz.open(pdf_path)

# Process each page
schools = []
for page in doc:
    text = page.get_text("text")
    words = text.split("\n")  # Splitting text by lines

    # Remove empty strings and strip spaces from each item
    words = [w.strip() for w in words if w.strip()]
    
    # Remove column headers if present
    if words[:5] == ["SCHOOL NAME", "DISTRICT", "COUNTY", "SUBCOUNTY", "PARISH"]:
        words = words[5:]

    i = 0
    while i < len(words):
        # Match a row that starts with a number (school entry)
        if re.match(r"^\d+\s", words[i]):  
            parts = words[i].split(" ", 1)  # Split the number from the school name
            school_name = parts[1] if len(parts) > 1 else ""
            i += 1  # Move to the next item
            
            # Ensure there are at least 4 more elements for location
            if i + 3 < len(words):
                district = words[i].strip()
                county = words[i + 1].strip()
                subcounty = words[i + 2].strip()
                parish = words[i + 3].strip()
                i += 4  # Move to the next school entry
                
                # Save the data
                school_data = {
                    "SCHOOL NAME": school_name,
                    "DISTRICT": district,
                    "COUNTY": county,
                    "SUBCOUNTY": subcounty,
                    "PARISH": parish
                }
                schools.append(school_data)
        else:
            i += 1  # Move to next line if no match

# Save extracted data to a JSON file
json_path = "schools.json"
with open(json_path, "w", encoding="utf-8") as json_file:
    json.dump(schools, json_file, indent=4)