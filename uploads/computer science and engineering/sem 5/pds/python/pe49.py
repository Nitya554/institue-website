from sklearn.feature_extraction.text import HashingVectorizer
documents = [
    "machine learning is fun",
    "python is great for data science",
    "hashing trick helps with large vocabulary",
    "feature extraction using hash function"
]
vectorizer = HashingVectorizer(n_features=10, alternate_sign=False)
hashed_features = vectorizer.transform(documents)
hashed_array = hashed_features.toarray()
print("Original Documents:")
for doc in documents:
    print("-", doc)
print("\nHashed Feature Matrix (10 features):")
print(hashed_array) 